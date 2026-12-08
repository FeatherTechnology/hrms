<?php
require '../../ajaxconfig.php';

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['staff' => []]);
    exit;
}

$result = [];

$stmt = $pdo->prepare("SELECT ii.* FROM individual_insurance ii WHERE ii.id = :id");
$stmt->execute([':id' => $id]);
$result = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];


echo json_encode([
    'staff' => $result
]);

$pdo = null;
?>