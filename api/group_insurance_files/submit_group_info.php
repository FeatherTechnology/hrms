<?php
require '../../ajaxconfig.php';
@session_start();

$company_id = $_POST['company_name'] ?? '';
$branch_id = $_POST['branch_name'] ?? [];
$department_id = $_POST['department'] ?? [];

if (!is_array($branch_id)) {
    $branch_id = explode(',', $branch_id);
}

if (!is_array($department_id)) {
    $department_id = explode(',', $department_id);
}

$branch_id = implode(',', $branch_id);
$department_id = implode(',', $department_id);

$insurance_company = $_POST['insurance_company'] ?? '';
$insurance_name = $_POST['insurance_name'] ?? '';
$insurance_type = $_POST['insurance_type'] ?? '';
$coverage_type = $_POST['coverage_type'] ?? '';
$policy_number = $_POST['policy_number'] ?? '';
$premium_amount = $_POST['premium_amount'] ?? 0;
$emp_contribution = $_POST['emp_contribution'] ?? 0;
$employer_contribution = $_POST['employer_contribution'] ?? 0;
$sum_insured = $_POST['sum_insured'] ?? 0;
$pol_start_date = $_POST['pol_start_date'] ?? '';
$pol_end_date = $_POST['pol_end_date'] ?? '';
$user_id = $_SESSION['user_id'] ?? 0;

$result = 0;

try {
    $qry = $pdo->prepare("INSERT INTO `group_insurance` 
        (`company_id`, `branch_id`, `department_id`, `insurance_company`, `insurance_name`, `insurance_type`, `coverage_type`, `policy_number`, `premium_amount`, `emp_contribution`, `employer_contribution`, `sum_insured`, `pol_start_date`, `pol_end_date`, `insert_login_id`, `created_on`) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, CURRENT_TIMESTAMP())");

    $qry->execute([
        $company_id,
        $branch_id,
        $department_id,
        $insurance_company,
        $insurance_name,
        $insurance_type,
        $coverage_type,
        $policy_number,
        $premium_amount,
        $emp_contribution,
        $employer_contribution,
        $sum_insured,
        $pol_start_date,
        $pol_end_date,
        $user_id
    ]);

    if ($qry) {
        $result = 1;
    }

    $last_id = $pdo->lastInsertId();

    echo json_encode([
        'result' => $result,
        'last_id' => $last_id
    ]);

} catch (Exception $e) {
    echo json_encode([
        'result' => 0,
        'message' => $e->getMessage()
    ]);
    exit;
}
?>