<?php
require '../../ajaxconfig.php';
@session_start();

$repayment_type = $_POST['repayment_type'] ?? '';
$staff_profile_id = $_POST['staff_profile_id'] ?? '';
$staff_grp_id = $_POST['staff_grp_id'] ?? '';
$deduction_month = $_POST['deduction_month'] ?? '';
$deduction_amount = $_POST['deduction_amount'] ?? '';
$bal_amount = $_POST['bal_amount'] ?? 0;
$user_id = $_SESSION['user_id'] ?? '';

$result = 0;

try {
    if (!empty($staff_grp_id)) {

        $deduction_month .= '-01';

        $check = $pdo->prepare("
            SELECT id
            FROM staff_deduction
            WHERE staff_grp_id = ? and repayment_type = 3 and staff_id = ?
              AND deduction_month = ?
            LIMIT 1
        ");
        $check->execute([$staff_grp_id, $staff_profile_id, $deduction_month]);

        if ($check->fetch()) {
            echo json_encode(3);
            exit;
        }

        $stmt = $pdo->prepare("
            INSERT INTO staff_deduction (
            repayment_type,
                staff_grp_id,
                staff_id,
                deduction_amount,
                deduction_month,
                bal_amout,
                insert_login_id,
                created_date
            ) VALUES (?,?, ?, ?, ?, ?, ?, NOW())
        ");

        if ($stmt->execute([
            $repayment_type,
            $staff_grp_id,
            $staff_profile_id,
            $deduction_amount,
            $deduction_month,
            $bal_amount,
            $user_id
        ])) {
            $result = 1;
        }

    } 
} catch (PDOException $e) {
    error_log($e->getMessage());
    $result = 0;
}

$pdo = null;

echo json_encode($result);
?>
