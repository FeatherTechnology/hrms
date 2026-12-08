
<?php

require '../../ajaxconfig.php';

$company_id = $_POST['company_id'];
$branch_id = $_POST['branch_id'] ?? '';
$dep_id = $_POST['dep_id'] ?? '';

$response = [];

try {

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
        AND sc.status = ?
    ";

    $params = [
        $company_id,
        1
    ];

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

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    if ($stmt->rowCount() > 0) {
        $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {

    $response['error'] = $e->getMessage();

}

$pdo = null;

echo json_encode($response);
