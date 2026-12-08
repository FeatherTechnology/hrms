
<?php
require '../../ajaxconfig.php';
@session_start();

header('Content-Type: application/json');

$repayment_type = 5;
$staff_profile_id = (int)($_POST['staff_profile_id'] ?? 0);
$staff_penalty_id = (int)($_POST['staff_penalty_id'] ?? 0);
$deduction_month = trim($_POST['deduction_month'] ?? '');
$deduction_amount = (float)($_POST['deduction_amount'] ?? 0);
$bal_amount = (float)($_POST['bal_amount'] ?? 0);
$user_id = $_SESSION['user_id'] ?? '';

try {

    if (
        $staff_profile_id <= 0 ||
        $staff_penalty_id <= 0 ||
        empty($deduction_month) ||
        $deduction_amount <= 0 ||
        empty($user_id)
    ) {
        echo json_encode(0);
        exit;
    }

    /* Convert YYYY-MM to YYYY-MM-01 */
    $date = DateTime::createFromFormat('!Y-m', $deduction_month);

    if (!$date || $date->format('Y-m') !== $deduction_month) {
        echo json_encode(0);
        exit;
    }

    $deduction_month = $date->format('Y-m-01');

    $pdo->beginTransaction();

    /* Get Penalty Details */
    $penaltyStmt = $pdo->prepare("
        SELECT penalty_amount, staff_id
        FROM staff_penalty
        WHERE id = ?
          AND status = 0
        FOR UPDATE
    ");

    $penaltyStmt->execute([$staff_penalty_id]);
    $penalty = $penaltyStmt->fetch(PDO::FETCH_ASSOC);

    if (!$penalty || (int)$penalty['staff_id'] !== $staff_profile_id) {
        $pdo->rollBack();
        echo json_encode(0);
        exit;
    }

    /* Duplicate Month Check */
    $check = $pdo->prepare("
        SELECT id
        FROM staff_deduction
        WHERE staff_penalty_id = ?
          AND repayment_type = ?
          AND staff_id = ?
          AND deduction_month = ?
        LIMIT 1
    ");

    $check->execute([
        $staff_penalty_id,
        $repayment_type,
        $staff_profile_id,
        $deduction_month
    ]);

    if ($check->fetch(PDO::FETCH_ASSOC)) {
        $pdo->rollBack();
        echo json_encode(3);
        exit;
    }

    /* Calculate Previous Deductions */
    $totalStmt = $pdo->prepare("
        SELECT COALESCE(SUM(deduction_amount), 0)
        FROM staff_deduction
        WHERE staff_penalty_id = ?
          AND repayment_type = ?
          AND staff_id = ?
    ");

    $totalStmt->execute([
        $staff_penalty_id,
        $repayment_type,
        $staff_profile_id
    ]);

    $total_deducted = (float)$totalStmt->fetchColumn();

    /* Insert Penalty Deduction */
    $stmt = $pdo->prepare("
        INSERT INTO staff_deduction (
            repayment_type,
            staff_penalty_id,
            staff_id,
            deduction_amount,
            deduction_month,
            bal_amout,
            insert_login_id,
            created_date
        ) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())
    ");

    $insert = $stmt->execute([
        $repayment_type,
        $staff_penalty_id,
        $staff_profile_id,
        $deduction_amount,
        $deduction_month,
        $bal_amount,
        $user_id
    ]);

    if ($insert) {
        $pdo->commit();
        echo json_encode(1);
    } else {
        $pdo->rollBack();
        echo json_encode(0);
    }

} catch (PDOException $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Penalty Deduction Error: " . $e->getMessage());
    echo json_encode(0);

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    error_log("Penalty Deduction Error: " . $e->getMessage());
    echo json_encode(0);
}

$pdo = null;
?>
