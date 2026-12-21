<?php
require "../../ajaxconfig.php";

$id = $_POST['id'];
$staff_profile_id = $_POST['staff_profile_id'];
$staff_id = $_POST['staff_id'];

try {

        $qry = $pdo->prepare("DELETE FROM `experience_info` WHERE `id` = :id");
        $qry->bindParam(':id', $id, PDO::PARAM_INT);
        if ($qry->execute()) {
            $result = 1; // Deleted.
        } else {
            throw new Exception();
        }
    
} catch (Exception $e) {
    $result = 2; // Handle general exceptions
}

echo json_encode($result);
