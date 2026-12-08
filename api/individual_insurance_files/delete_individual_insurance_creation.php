<?php
require "../../ajaxconfig.php";
session_start();
$id = (int)($_POST['id'] ?? 0);
$user_id = $_SESSION['user_id'] ?? $_SESSION['userid'] ?? 0;

$result = 2;

if ($id > 0) {
    try {
        $qry = $pdo->prepare("UPDATE individual_insurance SET status = 1, update_login_id = :user_id, updated_on = NOW() WHERE id = :id");

        $qry->execute([
            ':user_id' => $user_id,
            ':id' => $id
        ]);

        $result = 1;
    } catch (PDOException $e) {
        $result = 2;
    }
}

echo json_encode($result);
$pdo = null;
?>