
<?php
require '../../ajaxconfig.php';
@session_start();
$group_insurance_id = (int)($_POST['group_insurance_id'] ?? 0);
$staff_data = json_decode($_POST['staff_data'] ?? '[]', true);
$user_id = $_SESSION['user_id'] ?? 0;

try {

    if ($group_insurance_id <= 0 || !is_array($staff_data) || empty($staff_data)) {
        throw new Exception("Invalid group insurance or staff details!");
    }

    $pdo->beginTransaction();

    $sql = "INSERT INTO group_insurance_staff
                (
                    group_insurance_id,
                    staff_id,
                    nominee_id,
                    premium_amount,
                    insert_login_id,
                    created_on
                )
            VALUES
                (
                    :group_insurance_id,
                    :staff_id,
                    :nominee_id,
                    :premium_amount,
                    :insert_login_id,
                    NOW()
                )";

    $stmt = $pdo->prepare($sql);

    foreach ($staff_data as $staff) {

        $staff_id = (int)($staff['staff_id'] ?? 0);
        $nominee_id = !empty($staff['nominee_id']) ? (int)$staff['nominee_id'] : null;
        $premium_amount = (float)($staff['premium_amount'] ?? 0);

        if ($staff_id <= 0) {
            throw new Exception("Invalid staff details!");
        }

        $stmt->execute([
            ':group_insurance_id' => $group_insurance_id,
            ':staff_id' => $staff_id,
            ':nominee_id' => $nominee_id,
            ':premium_amount' => $premium_amount,
            ':insert_login_id' => $user_id
        ]);
    }

    $pdo->commit();

    echo json_encode([
        'result' => 1,
        'message' => 'Staff information saved successfully'
    ]);

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Group Insurance Staff Error: " . $e->getMessage());

    echo json_encode([
        'result' => 0,
        'message' => $e->getMessage()
    ]);
}

$pdo = null;
?>
