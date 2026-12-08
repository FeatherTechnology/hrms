<?php
require '../../ajaxconfig.php';

$staff_profile_id = $_POST['staff_profile_id'];

$qry = $pdo->query("SELECT * FROM `family_info` WHERE staff_profile_id='$staff_profile_id'");
if ($qry->rowCount() > 0) {
    $result = $qry->fetchAll(PDO::FETCH_ASSOC);
}
$pdo = null; //Close connection.

echo json_encode($result);