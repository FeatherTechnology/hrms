<?php
require "../../ajaxconfig.php";

$id = (int)($_POST['id'] ?? 0);
$insurance_id = (int)($_POST['insurance_id'] ?? 0);

try {
    if ($id <= 0 || $insurance_id <= 0) {
        throw new Exception("Invalid details");
    }

    // Check the total number of agents for this insurance
    $qry = $pdo->prepare("
        SELECT COUNT(*) 
        FROM individual_agent_info 
        WHERE insurance_id = :insurance_id
    ");
    $qry->execute([':insurance_id' => $insurance_id]);

    $agent_count = (int)$qry->fetchColumn();

    // Prevent deleting the last agent
    if ($agent_count <= 1) {
        $result = '0';
    } else {
        $qry = $pdo->prepare("
            DELETE FROM individual_agent_info 
            WHERE id = :id AND insurance_id = :insurance_id
        ");

        $qry->execute([
            ':id' => $id,
            ':insurance_id' => $insurance_id
        ]);

        $result = ($qry->rowCount() > 0) ? 1 : 2;
    }
} catch (Exception $e) {
    $result = 2;
}

echo json_encode($result);