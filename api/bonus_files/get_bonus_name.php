<?php
require '../../ajaxconfig.php';

$response = [];
$company_id = (int)($_POST['company_id'] ?? 0);

try {
    $stmt = $pdo->prepare("SELECT id, bonus_name, from_month, to_month
                           FROM bonus_creation
                           WHERE company_id = :company_id
                           ORDER BY id DESC");

    $stmt->execute([':company_id' => $company_id]);
    $response = $stmt->fetchAll(PDO::FETCH_ASSOC);

} catch (PDOException $e) {
    $response = [];
}

$pdo = null;

echo json_encode($response);
?>