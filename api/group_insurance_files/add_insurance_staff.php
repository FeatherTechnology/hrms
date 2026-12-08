<?php
require '../../ajaxconfig.php';
session_start();

$group_insurance_id = (int)($_POST['group_insurance_id'] ?? 0);
$staff_id = (int)($_POST['staff_id'] ?? 0);
$nominee_id = (int)($_POST['nominee_id'] ?? 0);
$premium_amount = (float)($_POST['premium_amount'] ?? 0);
$insert_login_id = $_SESSION['userid'] ?? $_SESSION['user_id'] ?? 0;

if (!$group_insurance_id || !$staff_id || !$nominee_id) {
    echo 0;
    exit;
}

try {
    $checkQry = $pdo->prepare("SELECT id FROM group_insurance_staff WHERE group_insurance_id = :group_insurance_id AND staff_id = :staff_id LIMIT 1");
    $checkQry->execute([
        ':group_insurance_id' => $group_insurance_id,
        ':staff_id' => $staff_id
    ]);

    if ($checkQry->fetch(PDO::FETCH_ASSOC)) {
        echo 3; // Already included
        exit;
    }

    $pdo->beginTransaction();

    $insertQry = $pdo->prepare("INSERT INTO group_insurance_staff 
        (group_insurance_id, staff_id, nominee_id, premium_amount, insert_login_id, created_on)
        VALUES 
        (:group_insurance_id, :staff_id, :nominee_id, :premium_amount, :insert_login_id, NOW())");

    $insertQry->execute([
        ':group_insurance_id' => $group_insurance_id,
        ':staff_id' => $staff_id,
        ':nominee_id' => $nominee_id,
        ':premium_amount' => $premium_amount,
        ':insert_login_id' => $insert_login_id
    ]);

    $pdo->commit();
    echo 1;

} catch (PDOException $e) {
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    echo 0;
}

$pdo = null;
?>