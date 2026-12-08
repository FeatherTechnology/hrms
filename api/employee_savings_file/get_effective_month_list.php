<?php
require '../../ajaxconfig.php';

$savings_id = $_POST['savings_id'] ?? '';

$result = array();

if (!empty($savings_id)) {

    $qry = $pdo->prepare("
        SELECT 
            id,
            employee_savings_id,
            savings_amount,
            effective_month
        FROM savings_effective_month
        WHERE employee_savings_id = :savings_id
        ORDER BY effective_month DESC
    ");

    $qry->execute([
        ':savings_id' => $savings_id
    ]);

    $result = $qry->fetchAll(PDO::FETCH_ASSOC);
}

echo json_encode($result);

$pdo = null;
?>