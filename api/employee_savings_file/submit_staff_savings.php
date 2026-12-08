<?php
require '../../ajaxconfig.php';
@session_start();

$company_name          = $_POST['company_name'];
$staff_name           = $_POST['staff_name'];
$savings_amount       = $_POST['savings_amount'];
$int_rate_per_annam  = $_POST['int_rate_per_annam'];
$int_rate_per_month  = $_POST['int_rate_per_month'];
$effective_month = $_POST['effective_month'] . '-01';

$user_id = $_SESSION['user_id'];

$result = 0;

try {

    $pdo->beginTransaction();

    // Insert into department_creation
    $stmt = $pdo->prepare("
        INSERT INTO employee_savings 
        (company_id, staff_id, int_rate_per_annam, int_rate_per_month, insert_login_id, created_date)
        VALUES (?, ?, ?, ?, ?, NOW())
    ");

    $qry = $stmt->execute([
        $company_name,
        $staff_name,
        $int_rate_per_annam,
        $int_rate_per_month,
        $user_id
    ]);

    if ($qry) {

        // Get inserted ID
        $employee_savings_id = $pdo->lastInsertId();

        // Insert into second table
        $stmt = $pdo->prepare("
            INSERT INTO savings_effective_month 
            (employee_savings_id, savings_amount, effective_month,insert_login_id ,created_date)
            VALUES (?, ?, ?, ? , Now())
        ");

        $qry2 = $stmt->execute([
            $employee_savings_id,
            $savings_amount,
            $effective_month,
            $user_id
        ]);

        if ($qry2) {
            $pdo->commit();
            $result = 1;
        } else {
            $pdo->rollBack();
        }

    } else {
        $pdo->rollBack();
    }

} catch (Exception $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    $result = 0;
}

$pdo = null;

echo json_encode($result);
?>