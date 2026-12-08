
<?php
require '../../ajaxconfig.php';
@session_start();

$company_id = $_POST['company_name'] ?? '';
$branch_id = $_POST['branch_name'] ?? '';
$department_id = $_POST['department'] ?? '';
$staff_name = $_POST['staff_name'] ?? '';
$insurance_company = $_POST['insurance_company'] ?? '';
$insurance_name = $_POST['insurance_name'] ?? '';
$insurance_type = $_POST['insurance_type'] ?? '';
$coverage_type = $_POST['coverage_type'] ?? '';
$policy_holder = $_POST['policy_holder'] ?? '';
$staff_nominee = $_POST['staff_nominee'] ?? '';
$policy_number = $_POST['policy_number'] ?? '';
$user_id = $_SESSION['user_id'] ?? 0;

$result = 0;

try {

    $qry = $pdo->prepare("INSERT INTO `individual_insurance`
        (`company_id`, `branch_id`, `department_id`, `staff_id`,
        `insurance_company`, `insurance_name`, `insurance_type`,
        `coverage_type`, `policy_holder`, `staff_nominee`,
        `policy_number`, `insert_login_id`, `created_on`)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP())");

    $qry->execute([
        $company_id,
        $branch_id,
        $department_id,
        $staff_name,
        $insurance_company,
        $insurance_name,
        $insurance_type,
        $coverage_type,
        $policy_holder,
        $staff_nominee,
        $policy_number,
        $user_id
    ]);

    $result = 1;

    echo json_encode([
        'result' => $result,
        'last_id' => $pdo->lastInsertId()
    ]);

} catch (Exception $e) {

    echo json_encode([
        'result' => 0,
        'message' => $e->getMessage()
    ]);

    exit;
}

?>
