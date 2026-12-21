
<?php

require '../../ajaxconfig.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';

$company_id = $_POST['company_id'] ?? '';
$branch_id  = $_POST['branch_id'] ?? '';
$dep_id     = $_POST['dep_id'] ?? '';

$response = [];

try {

    // Get logged-in user details
    $userStmt = $pdo->prepare("
        SELECT
            u.id,
            u.user_type,
            u.staff_name_id,
            u.director_name
        FROM users u
        WHERE u.id = ?
    ");
    $userStmt->execute([$user_id]);
    $userData = $userStmt->fetch(PDO::FETCH_ASSOC);

    if (!$userData) {
        echo json_encode([]);
        exit;
    }

    $user_type = $userData['user_type'];
    $my_staff_id = $userData['staff_name_id'];

    // Get reporting staff IDs
    $reportingStaff = [];

    if ($user_type == 2) {

        // Staff: Get directly reporting staff
        $reportingStmt = $pdo->prepare("
            SELECT DISTINCT rpm.reporting_staff
            FROM reporting_person rp
            INNER JOIN reporting_person_mapping rpm
                ON rpm.reporting_person_id = rp.id
            WHERE rp.user_type = 2
            AND rp.reporting_person = ?
        ");

        $reportingStmt->execute([$my_staff_id]);
        $reportingStaff = $reportingStmt->fetchAll(PDO::FETCH_COLUMN);

    } elseif ($user_type == 1) {

        // Director: Get all reporting staff recursively
        $director_id = $userData['director_name'];

        $reportingStmt = $pdo->prepare("
            WITH RECURSIVE staff_hierarchy AS (

                SELECT
                    rpm.reporting_staff AS staff_id
                FROM reporting_person rp
                INNER JOIN reporting_person_mapping rpm
                    ON rpm.reporting_person_id = rp.id
                WHERE rp.user_type = 1
                AND rp.director_id = ?

                UNION ALL

                SELECT
                    rpm2.reporting_staff AS staff_id
                FROM staff_hierarchy sh
                INNER JOIN reporting_person rp2
                    ON rp2.user_type = 2
                    AND rp2.reporting_person = sh.staff_id
                INNER JOIN reporting_person_mapping rpm2
                    ON rpm2.reporting_person_id = rp2.id
            )

            SELECT DISTINCT staff_id
            FROM staff_hierarchy
        ");

        $reportingStmt->execute([$director_id]);
        $reportingStaff = $reportingStmt->fetchAll(PDO::FETCH_COLUMN);

    }

    // No reporting staff means no results
    if (empty($reportingStaff)) {
        echo json_encode([]);
        exit;
    }

    // Main staff query
    $sql = "
        SELECT
            sc.id,
            sc.staff_name
        FROM staff_creation sc

        LEFT JOIN occupation_info oi ON oi.id = (
            SELECT MAX(id)
            FROM occupation_info
            WHERE staff_profile_id = sc.id
            AND effective_from <= NOW()
        )

        WHERE sc.company_id = ?
        AND sc.status = 1
    ";

    $params = [$company_id];

    // Reporting person condition
    $placeholders = implode(',', array_fill(0, count($reportingStaff), '?'));

    $sql .= " AND sc.id IN ($placeholders)";

    $params = array_merge($params, $reportingStaff);

    // Branch condition
    if (!empty($branch_id)) {
        $sql .= " AND oi.branch_id = ?";
        $params[] = $branch_id;
    }

    // Department condition
    if (!empty($dep_id)) {
        $sql .= " AND oi.department = ?";
        $params[] = $dep_id;
    }

    $sql .= " ORDER BY sc.staff_name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {

    $response = [
        'error' => $e->getMessage()
    ];

}

$pdo = null;

echo json_encode($response);
