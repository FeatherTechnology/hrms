
<?php

include '../../ajaxconfig.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';
$id = (int) ($_POST['id'] ?? 0);
try {

    $sql = "UPDATE staff_penalty SET status = 1, update_login_id = ?, updated_date = NOW() WHERE id = ? ";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$user_id, $id]);

    echo $stmt->rowCount() > 0 ? 1 : 3;

} catch (Throwable $e) {

    error_log('Penalty update failed: ' . $e->getMessage());
    echo 2;

}

$pdo = null;

?>
