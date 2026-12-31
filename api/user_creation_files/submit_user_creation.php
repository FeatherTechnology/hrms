<?php
require "../../ajaxconfig.php";
@session_start();
$user_id = $_SESSION['user_id'];

$user_type = $_POST['user_type'];
$director_name = $_POST['director_name'];

$multi_company_name = $_POST['multi_company_name'] ?? [];
if (is_array($multi_company_name)) {
    $multi_company_name = implode(',', $multi_company_name);
}


$multiple_dir_branch = $_POST['multiple_dir_branch'] ?? [];

if (is_array($multiple_dir_branch)) {
    $multiple_dir_branch = implode(',', $multiple_dir_branch);
}


$staff_branch_mapping = $_POST['staff_branch_mapping'] ?? [];

if (is_array($staff_branch_mapping)) {
    $staff_branch_mapping = implode(',', $staff_branch_mapping);
}


$staff_department_mapping = $_POST['staff_department_mapping'] ?? [];

if (is_array($staff_department_mapping)) {
    $staff_department_mapping = implode(',', $staff_department_mapping);
}


$company_name = $_POST['company_name'];
$staff_name = $_POST['staff_name'];
$staff_id = $_POST['staff_id'];
$user_name = $_POST['user_name'];
$password = $_POST['password'];
$confirm_password = $_POST['confirm_password'];
$download_access = $_POST['download_access'];
$feedback_access = $_POST['feedback_access'];
$feedback_access_type = $_POST['feedback_access_type'];
$report_access = $_POST['report_access'];
$home_access = $_POST['home_access'];
$penalty_access = $_POST['penalty_access'];
$attendance_access = $_POST['attendance_access'];

$allowed_request_type = $_POST['allowed_request_type'] ?? [];
if (is_array($allowed_request_type)) {
    $allowed_request_type = implode(',', $allowed_request_type);
}

$approval_required = $_POST['approval_required'];
$approval_view = $_POST['approval_view'];

$approved_request_type = $_POST['approved_request_type'] ?? [];
if (is_array($approved_request_type)) {
    $approved_request_type = implode(',', $approved_request_type);
}

$submenus = $_POST['submenus'];

if (!empty($submenus)) {
    array_unshift($submenus, '1');
}

$submenus = implode(',', $submenus);

$id = $_POST['id'];
try {
    // Begin transaction
    $pdo->beginTransaction();
    // Get the latest Branch code

    if ($id != '0' && $id != '') {
        $qry = $pdo->query("UPDATE `users` SET `user_type`='$user_type',`director_name` = '$director_name',`director_company` = '$multi_company_name',`director_branch`='$multiple_dir_branch', `company_id`='$company_name',`staff_name_id`='$staff_name', `staff_id`='$staff_id',`mapping_branch`='$staff_branch_mapping',`mapping_department`='$staff_department_mapping',`user_name`='$user_name',`password`='$password',`confirm_password`='$confirm_password',`download_access`='$download_access', `feedback_access`='$feedback_access', `feedback_access_type`='$feedback_access_type', `report_access`= '$report_access', `home_access`='$home_access',`penalty_access`='$penalty_access',`attendance_access`='$attendance_access', `allowed_request_type`='$allowed_request_type', `approval_required`='$approval_required',`approval_view`='$approval_view', `approved_request_type`='$approved_request_type', `screens`='$submenus', `status` = '0', `update_login_id`='$user_id',`updated_on`=now() WHERE `id`='$id'");
        if ($qry) {
            $status = '1';
            $last_id = $id;
        }
    } else {
        $qry = $pdo->query("INSERT INTO `users`(`user_type`,`director_name`,`director_company`,`director_branch`, `company_id`,   `staff_name_id`, `staff_id`,`mapping_branch`,`mapping_department`, `user_name`, `password`, `confirm_password`, `download_access`, `feedback_access`, `feedback_access_type`, `report_access`,`home_access`,`penalty_access`,`attendance_access`, `allowed_request_type`, `approval_required`,`approval_view`,`approved_request_type`, `screens`, `insert_login_id`, `created_on`) VALUES ('$user_type','$director_name','$multi_company_name','$multiple_dir_branch', '$company_name', '$staff_name', '$staff_id','$staff_branch_mapping', '$staff_department_mapping','$user_name', '$password', '$confirm_password', '$download_access','$feedback_access','$feedback_access_type','$report_access','$home_access','$penalty_access','$attendance_access', '$allowed_request_type', '$approval_required','$approval_view', '$approved_request_type', '$submenus','$user_id',now())");
        if ($qry) {
            $status = '2';
            $last_id = $pdo->lastInsertId();
        }
    }
    // Commit transaction
    $pdo->commit();
} catch (Exception $e) {
    // Rollback the transaction on error
    $pdo->rollBack();
    echo "Error: " . $e->getMessage();
    exit;
}
$result = array('status' => $status, 'last_id' => $last_id);
echo json_encode($result);
