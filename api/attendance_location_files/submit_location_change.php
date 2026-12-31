<?php

require '../../ajaxconfig.php';
@session_start();

$occ_id              = $_POST['occ_id'];
$off_type            = $_POST['off_type'];
$assigned_branches   = $_POST['assigned_branches']  ?? '';


$result = 0;

/* Update Location Access */
$stmt = $pdo->prepare("UPDATE `occupation_info` SET `off_type`= ? ,`assigned_branches`= ? WHERE `id`= ?  ");

$qry = $stmt->execute([ $off_type,$assigned_branches,$occ_id]);

if ($qry) {
    $result = 1; // Update Successful
}



$pdo = null; // Close Connection

echo json_encode($result);
