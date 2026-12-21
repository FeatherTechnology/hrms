
<?php

include '../../ajaxconfig.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';
$staff_id = (int) ($_POST['staff_id'] ?? 0);
try {

    $sql = "UPDATE `staff_creation` SET `relieve_date`='',`status`='1',`update_login_id`=?,`updated_on`= NOW() WHERE `id` = ?";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $staff_id]);

    echo $stmt->rowCount() > 0 ? 1 : 3;

} catch (Throwable $e) {

    error_log('Staff Status update failed: ' . $e->getMessage());
    echo 2;

}

$pdo = null;

?>
