
<?php
session_start();

include('../../ajaxconfig.php');

$user_id = $_SESSION["user_id"] ?? '';

$response = array(
    'user_name' => '',
    'pic' => ''
);

$qry = $pdo->prepare("
    SELECT 
        u.user_name,
        u.user_type,
        sc.pic
    FROM users u
    LEFT JOIN staff_creation sc 
        ON sc.id = u.staff_name_id
    WHERE u.id = ?
");

$qry->execute([$user_id]);

if ($row = $qry->fetch(PDO::FETCH_ASSOC)) {

    $response['user_name'] = $row['user_name'];

    // Staff login
    if ($row['user_type'] == 2) {
        $response['pic'] = $row['pic'] ?? '';
    }

    // Director login
    else if ($row['user_type'] == 1) {
        $response['pic'] = '';
    }
}

echo json_encode($response);
