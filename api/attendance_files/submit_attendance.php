<?php
// Save attendance regularization details (Insert/Update).

require "../../ajaxconfig.php";
@session_start();

$user_id = $_SESSION['user_id'] ?? '';

$att_id = $_POST['att_id'] ?? '';
$stf_prf_id = $_POST['stf_prf_id'] ?? '';
$cmpy_id = $_POST['cmpy_id'] ?? '';
$branch_id = $_POST['branch_id'] ?? '';
$dep_id = $_POST['dep_id'] ?? '';
$des_id = $_POST['des_id'] ?? '';
$team_id = $_POST['team_id'] ?? '';
$staff_type = $_POST['staff_type'] ?? '';

if ($staff_type == 'Employer') {
    $staff_type = 1;
} elseif ($staff_type == 'Employee') {
    $staff_type = 2;
}

$deduction_amount = $_POST['deduction_amount'] ?? '';
$reason = $_POST['reason'] ?? '';

$entry_datetime = !empty($_POST['entry_time'])
    ? $_POST['entry_time']
    : null;

$exit_datetime = !empty($_POST['exit_time'])
    ? $_POST['exit_time']
    : null;

$updated_by = !empty($entry_datetime) ? $user_id : '';
$updated_exit_by = !empty($exit_datetime) ? $user_id : '';

try {

    if ($att_id != '') {

        // UPDATE attendance
        $sql = "UPDATE `attendance` SET
            `updated_time` = ?,
            `updated_exit_time` = ?,
            `updated_by` = ?,
            `updated_exit_by` = ?,
            `reason` = ?,
            `update_login_id` = ?,
            `updated_date` = NOW(),
            `deduction_amount` = ?
            WHERE id = ?";

        $qry = $pdo->prepare($sql);

        $qry->execute([
            $entry_datetime,
            $exit_datetime,
            $updated_by,
            $updated_exit_by,
            $reason,
            $user_id,
            $deduction_amount,
            $att_id
        ]);

        $result = '3';

    } else {

        // INSERT attendance
        $sql = "INSERT INTO `attendance` (
            `staff_profile_id`,
            `company_id`,
            `branch_id`,
            `dep_id`,
            `des_id`,
            `team_id`,
            `staff_type`,
            `updated_time`,
            `updated_exit_time`,
            `updated_by`,
            `updated_exit_by`,
            `deduction_amount`,
            `reason`,
            `update_login_id`,
            `updated_date`
        ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

        $qry = $pdo->prepare($sql);

        $qry->execute([
            $stf_prf_id,
            $cmpy_id,
            $branch_id,
            $dep_id,
            $des_id,
            $team_id,
            $staff_type,
            $entry_datetime,
            $exit_datetime,
            $updated_by,
            $updated_exit_by,
            $deduction_amount,
            $reason,
            $user_id
        ]);

        $result = '1';
    }

} catch (PDOException $e) {

    echo json_encode([
        'result' => 'error',
        'message' => $e->getMessage()
    ]);
    exit;
}

$pdo = null;

echo json_encode(['result' => $result]);
?>
