<?php
include '../../ajaxconfig.php';
session_start();

$user_id = $_SESSION['user_id'] ?? '';
$id = $_POST['id'] ?? '';

if (empty($user_id) || empty($id) || $id < 1) {
    echo 2;
    exit;
}

try {
    $sql = "UPDATE staff_gift_creation
            SET status = '1',
                update_login_id = ?,
                updated_date = NOW()
            WHERE id = ?";

    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([$user_id, $id]);

    if ($result) {
        echo 1;
    } else {
        echo 2;
    }

} catch (Throwable $e) {
    error_log('Staff gift status update failed: ' . $e->getMessage());
    echo 2;
}
?>