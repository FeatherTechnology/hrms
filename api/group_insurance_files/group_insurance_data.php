<?php
require '../../ajaxconfig.php';

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['staff' => [], 'ctc' => []]);
    exit;
}

$result = [];

$stmt = $pdo->prepare("SELECT gi.* FROM group_insurance gi WHERE gi.id = :id");
$stmt->execute([':id' => $id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

$insuranceData = [];

$insuranceQry = $pdo->prepare("SELECT * FROM group_insurance_staff WHERE group_insurance_id = :id");
$insuranceQry->execute([':id' => $id]);
$insuranceData = $insuranceQry->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'staff' => $result,
    'ctc' => $insuranceData
]);

$pdo = null;
?>