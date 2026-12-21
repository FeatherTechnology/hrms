
<?php

require '../../ajaxconfig.php';
session_start();

$company_name = $_POST['company_name'] ?? '';
$staff_id = $_POST['staff_name'] ?? '';
$penalty_type = $_POST['penalty_type'] ?? '';
$penalty_amount = $_POST['penalty_amount'] ?? '';
$ded_frm_salary = $_POST['ded_frm_salary'] ?? '';

$ded_start_month = !empty($_POST['ded_start_month'])
    ? $_POST['ded_start_month'] . '-01'
    : null;

$ded_amount = $_POST['ded_amount'] ?? '';

$penalty_id = $_POST['penalty_id'] ?? '';

$user_id = $_SESSION['user_id'] ?? '';

$result = 0;

try {

    if (!empty($penalty_id)) {

        // UPDATE existing penalty

        $sql = "UPDATE staff_penalty SET
                    company_id = :company_id,
                    staff_id = :staff_id,
                    penalty_type = :penalty_type,
                    penalty_amount = :penalty_amount,
                    ded_frm_salary = :ded_frm_salary,
                    ded_start_month = :ded_start_month,
                    ded_amount = :ded_amount,
                    update_login_id = :user_id,
                    updated_date = NOW()
                WHERE id = :id";

        $stmt = $pdo->prepare($sql);

        $result = $stmt->execute([
            ':company_id' => $company_name,
            ':staff_id' => $staff_id,
            ':penalty_type' => $penalty_type,
            ':penalty_amount' => $penalty_amount,
            ':ded_frm_salary' => $ded_frm_salary,
            ':ded_start_month' => $ded_start_month,
            ':ded_amount' => $ded_amount,
            ':user_id' => $user_id,
            ':id' => $penalty_id
        ]) ? 2 : 0;

    } else {

        // INSERT new penalty

        $sql = "INSERT INTO staff_penalty (
                    company_id,
                    staff_id,
                    penalty_type,
                    penalty_amount,
                    ded_frm_salary,
                    ded_start_month,
                    ded_amount,
                    status,
                    insert_login_id,
                    created_date
                ) VALUES (
                    :company_id,
                    :staff_id,
                    :penalty_type,
                    :penalty_amount,
                    :ded_frm_salary,
                    :ded_start_month,
                    :ded_amount,
                    0,
                    :user_id,
                    NOW()
                )";

        $stmt = $pdo->prepare($sql);

        $result = $stmt->execute([
            ':company_id' => $company_name,
            ':staff_id' => $staff_id,
            ':penalty_type' => $penalty_type,
            ':penalty_amount' => $penalty_amount,
            ':ded_frm_salary' => $ded_frm_salary,
            ':ded_start_month' => $ded_start_month,
            ':ded_amount' => $ded_amount,
            ':user_id' => $user_id
        ]) ? 1 : 0;

    }

} catch (PDOException $e) {

    error_log($e->getMessage());
    $result = 0;

}

echo json_encode($result);

$pdo = null;
?>
