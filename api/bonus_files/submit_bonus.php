<?php
require "../../ajaxconfig.php";
session_start();

header('Content-Type: application/json');

$user_id = (int)($_SESSION['user_id'] ?? 0);
$data = json_decode($_POST['bonus_data'] ?? '', true);

if (!$data || empty($data['staff']) || !is_array($data['staff'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid bonus data'
    ]);
    exit;
}

try {

    $pdo->beginTransaction();

    // Insert common bonus information
    $sql = "INSERT INTO bonus_creation (
                company_id,
                bonus_name,
                from_month,
                to_month,
                bonus_percentage,
                probation_period,
                staff_status,
                insert_login_id
            ) VALUES (
                :company_id,
                :bonus_name,
                :from_month,
                :to_month,
                :bonus_percentage,
                :probation_period,
                :staff_status,
                :insert_login_id
            )";

    $stmt = $pdo->prepare($sql);

    $stmt->execute([
        ':company_id' => (int)$data['company_id'],
        ':bonus_name' => trim($data['bonus_name']),
        ':from_month' => $data['from_month'],
        ':to_month' => $data['to_month'],
        ':bonus_percentage' => (float)$data['bonus_percentage'],
        ':probation_period' => (int)$data['probation_period'],
        ':staff_status' => (int)$data['staff_status'],
        ':insert_login_id' => $user_id
    ]);

    // Get newly created bonus ID
    $bonus_id = $pdo->lastInsertId();

    // Insert individual employee bonus details
    $detail_sql = "INSERT INTO bonus_approval_details (
                        bonus_id,
                        staff_profile_id,
                        total_earned,
                        earned_bonus,
                        approved_bonus
                    ) VALUES (
                        :bonus_id,
                        :staff_profile_id,
                        :total_earned,
                        :earned_bonus,
                        :approved_bonus
                    )";

    $detail_stmt = $pdo->prepare($detail_sql);

    foreach ($data['staff'] as $staff) {

        $detail_stmt->execute([
            ':bonus_id' => $bonus_id,
            ':staff_profile_id' => (int)$staff['staff_profile_id'],
            ':total_earned' => (float)$staff['total_earned'],
            ':earned_bonus' => (float)$staff['earned_bonus'],
            ':approved_bonus' => (float)$staff['approved_bonus']
        ]);
    }

    $pdo->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Bonus details saved successfully',
        'bonus_id' => $bonus_id
    ]);

} catch (Throwable $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log($e->getMessage());

    echo json_encode([
        'status' => 'error',
        'message' => 'Failed to save bonus details'
    ]);
}
?>