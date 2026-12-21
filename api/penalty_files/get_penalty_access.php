
<?php

require '../../ajaxconfig.php';

session_start();

$userid = $_SESSION['user_id'] ?? '';

$response = [];

try {

    $sql = "SELECT id,  penalty_access FROM users WHERE id = ? ";
    $params = [$userid];

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);

    if ($stmt->rowCount() > 0) {
        $response = $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

} catch (PDOException $e) {

    $response['error'] = $e->getMessage();

}

$pdo = null;

echo json_encode($response);
