<?php
include '../../ajaxconfig.php';

$company_id = (int)($_POST['company_id'] ?? 0);
$branch_id = $_POST['branch_id'] ?? [];
$dept_id = $_POST['dept_id'] ?? [];

if (!is_array($branch_id)) {
    $branch_id = ($branch_id !== '') ? explode(',', $branch_id) : [];
}

if (!is_array($dept_id)) {
    $dept_id = ($dept_id !== '') ? explode(',', $dept_id) : [];
}

$branch_id = array_filter(array_map('intval', $branch_id));
$dept_id = array_filter(array_map('intval', $dept_id));

if (!$company_id) {
    echo json_encode([]);
    exit;
}

$params = [':company_id' => $company_id];

$where = " WHERE sc.company_id = :company_id
           AND sc.status != 4
           AND (
                sc.relieve_date IS NULL
                OR sc.relieve_date = ''
                OR sc.relieve_date >= CURDATE()
           ) ";

$filterConditions = [];

// Branch filter
if (!empty($branch_id)) {
    $placeholders = [];

    foreach ($branch_id as $index => $id) {
        $key = ':branch' . $index;
        $placeholders[] = $key;
        $params[$key] = $id;
    }

    $filterConditions[] = "oi.branch_id IN (" . implode(',', $placeholders) . ")";
}

// Department filter
if (!empty($dept_id)) {
    $placeholders = [];

    foreach ($dept_id as $index => $id) {
        $key = ':dept' . $index;
        $placeholders[] = $key;
        $params[$key] = $id;
    }

    $filterConditions[] = "oi.department IN (" . implode(',', $placeholders) . ")";
}

// Both filters must match when both are selected
if (!empty($filterConditions)) {
    $where .= " AND (" . implode(' AND ', $filterConditions) . ")";
}

$sql = "SELECT
            sc.id,
            sc.staff_name,
            sc.joining_date,
            sc.relieve_date,
            sc.status,
            bc.branch_name,
            dc.department_name,
            tc.team_name
        FROM staff_creation sc
        INNER JOIN (
            SELECT oi1.*
            FROM occupation_info oi1
            INNER JOIN (
                SELECT staff_profile_id, MAX(id) AS latest_id
                FROM occupation_info
                GROUP BY staff_profile_id
            ) latest ON latest.latest_id = oi1.id
        ) oi ON sc.id = oi.staff_profile_id
           LEFT JOIN branch_creation bc ON bc.id = oi.branch_id
        LEFT JOIN department_creation dc ON dc.id = oi.department
        LEFT JOIN team_name_creation tc ON tc.id = oi.team
        $where
        ORDER BY sc.staff_name ASC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$staffList = $stmt->fetchAll(PDO::FETCH_ASSOC);

if (!empty($staffList)) {

    $staffIds = array_column($staffList, 'id');

    $placeholders = [];
    $familyParams = [];

    foreach ($staffIds as $index => $id) {
        $key = ':staff' . $index;
        $placeholders[] = $key;
        $familyParams[$key] = $id;
    }

    $familySql = "SELECT
                    id,
                    staff_profile_id,
                    fam_name,
                    fam_relationship
                  FROM family_info
                  WHERE staff_profile_id IN (" . implode(',', $placeholders) . ")
                  ORDER BY fam_name ASC";

    $familyStmt = $pdo->prepare($familySql);
    $familyStmt->execute($familyParams);

    $familyList = $familyStmt->fetchAll(PDO::FETCH_ASSOC);

    $familyGrouped = [];

    foreach ($familyList as $family) {
        $familyGrouped[$family['staff_profile_id']][] = $family;
    }

    foreach ($staffList as &$staff) {
        $staff['family_members'] = $familyGrouped[$staff['id']] ?? [];
    }

    unset($staff);
}

echo json_encode($staffList);
