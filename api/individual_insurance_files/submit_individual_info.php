
<?php
require '../../ajaxconfig.php';
@session_start();

$premium_amount = $_POST['premium_amount'] ?? 0;
$emp_contribution = $_POST['emp_contribution'] ?? 0;
$employer_contribution = $_POST['employer_contribution'] ?? 0;
$sum_insured = $_POST['sum_insured'] ?? 0;
$pol_start_date = $_POST['pol_start_date'] ?? '';
$pol_end_date = $_POST['pol_end_date'] ?? '';
$total_deduction = $_POST['total_deduction'] ?? 0;
$monthly_deduction = $_POST['monthly_deduction'] ?? 0;
$deduction_start_month = $_POST['deduction_start_month'] ?? '';
$insurance_id = $_POST['insurance_id'] ?? '';
$user_id = $_SESSION['user_id'] ?? 0;

$result = 0;

try {



    $qry = $pdo->prepare("UPDATE `individual_insurance` SET
            `premium_amount` = ?,
            `emp_contribution` = ?,
            `employer_contribution` = ?,
            `sum_insured` = ?,
            `pol_start_date` = ?,
            `pol_end_date` = ?,
            `total_deduction` = ?,
            `monthly_deduction` = ?,
            `deduction_start_month` = ?,
            `update_login_id` = ?,
            `updated_on` = CURRENT_TIMESTAMP()
            WHERE `id` = ?");

    $qry->execute([
        $premium_amount,
        $emp_contribution,
        $employer_contribution,
        $sum_insured,
        $pol_start_date,
        $pol_end_date,
        $total_deduction,
        $monthly_deduction,
        $deduction_start_month,
        $user_id,
        $insurance_id
    ]);
     if ($qry) {
        $result = 1;
     }

    echo json_encode([
        'result' => $result
    ]);
} catch (Exception $e) {
    echo json_encode([
        'result' => 0,
        'message' => $e->getMessage()
    ]);
    exit;
}
?>
