<?php
require "../../ajaxconfig.php";

$id = $_POST['id'];
$group_insurance_id = $_POST['group_insurance_id'];

try {
    $qry = $pdo->query("SELECT * FROM group_agent_info WHERE group_insurance_id = '$group_insurance_id' ");
    if ($qry->rowCount() == 1 && $group_insurance_id != '') { //If Only one count of Agent for the Insurance then restrict to delete.
        $result = '0';
    } else {
        $qry = $pdo->prepare("DELETE FROM `group_agent_info` WHERE `id` = :id");
        $qry->bindParam(':id', $id, PDO::PARAM_INT);
        if ($qry->execute()) {
            $result = 1; // Deleted.
        } else {
            throw new Exception();
        }
    }
} catch (Exception $e) {
    $result = 2; // Handle general exceptions
}

echo json_encode($result);
