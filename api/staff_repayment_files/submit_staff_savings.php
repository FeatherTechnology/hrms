
<?php
require '../../ajaxconfig.php';
@session_start();

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? '';

$repayment_type = (int)($_POST['repayment_type'] ?? 0);
$staff_profile_id = (int)($_POST['staff_profile_id'] ?? 0);
$staff_saving_id = (int)($_POST['staff_saving_id'] ?? 0);

$deduction_selected = (int)($_POST['deduction_selected'] ?? 0);
$fund_selected = (int)($_POST['fund_selected'] ?? 0);
$withdrawal_selected = (int)($_POST['withdrawal_selected'] ?? 0);

/* Deduction Details */
$deduction_month = trim($_POST['deduction_month'] ?? '');
$deduction_amount_input = $_POST['deduction_amount'] ?? '';
$bal_amount = (float)($_POST['bal_amount'] ?? 0);

/* Fund Details */
$fund_month = trim($_POST['fund_month'] ?? '');
$fund_amount_input = $_POST['fund_amount'] ?? '';
$fund_start_month = trim($_POST['fund_start_month'] ?? '');

/* Withdrawal Details */
$withdrawal_month = trim($_POST['withdrawal_month'] ?? '');
$withdrawal_amount_input = $_POST['withdrawal_amount'] ?? '';

/* Convert YYYY-MM to YYYY-MM-01 */
function convertMonth($month)
{
    if (empty($month)) {
        return null;
    }

    $date = DateTime::createFromFormat('!Y-m', $month);

    if (!$date || $date->format('Y-m') !== $month) {
        return false;
    }

    return $date->format('Y-m-01');
}

try {

    if (
        $staff_profile_id <= 0 ||
        $staff_saving_id <= 0 ||
        $repayment_type <= 0 ||
        empty($user_id)
    ) {
        echo json_encode(0);
        exit;
    }

    if (!$deduction_selected && !$fund_selected && !$withdrawal_selected) {
        echo json_encode(0);
        exit;
    }

    /* Initialize database values */
    $deduction_date = null;
    $deduction_amount = null;

    $fund_date = null;
    $fund_start_date = null;
    $fund_amount = null;

    $withdrawal_date = null;
    $withdrawal_amount = null;

    /* =================================================
       DEDUCTION VALIDATION
    ================================================= */

    if ($deduction_selected) {

        $deduction_date = convertMonth($deduction_month);

        if (
            $deduction_date === false ||
            $deduction_date === null ||
            $deduction_amount_input === '' ||
            !is_numeric($deduction_amount_input) ||
            (float)$deduction_amount_input <= 0
        ) {
            echo json_encode(0);
            exit;
        }

        $deduction_amount = (float)$deduction_amount_input;

        if ($bal_amount > 0 && $deduction_amount > $bal_amount) {
            echo json_encode(0);
            exit;
        }
    }

    /* =================================================
       FUND VALIDATION
    ================================================= */

    if ($fund_selected) {

        $fund_date = convertMonth($fund_month);
        $fund_start_date = convertMonth($fund_start_month);

        if (
            $fund_date === false ||
            $fund_date === null ||
            $fund_start_date === false ||
            $fund_start_date === null ||
            $fund_amount_input === '' ||
            !is_numeric($fund_amount_input) ||
            (float)$fund_amount_input <= 0
        ) {
            echo json_encode(0);
            exit;
        }

        $fund_amount = (float)$fund_amount_input;
    }

    /* =================================================
       WITHDRAWAL VALIDATION
    ================================================= */

    if ($withdrawal_selected) {

        $withdrawal_date = convertMonth($withdrawal_month);

        if (
            $withdrawal_date === false ||
            $withdrawal_date === null ||
            $withdrawal_amount_input === '' ||
            !is_numeric($withdrawal_amount_input) ||
            (float)$withdrawal_amount_input <= 0
        ) {
            echo json_encode(0);
            exit;
        }

        $withdrawal_amount = (float)$withdrawal_amount_input;
    }

    /* =================================================
       DUPLICATE CHECK - DEDUCTION
    ================================================= */

    if ($deduction_selected) {

        $check = $pdo->prepare("
            SELECT id
            FROM staff_deduction
            WHERE staff_saving_id = ?
              AND repayment_type = 2
              AND staff_id = ?
              AND deduction_month = ?
            LIMIT 1
        ");

        $check->execute([
            $staff_saving_id,
            $staff_profile_id,
            $deduction_date
        ]);

        if ($check->fetch(PDO::FETCH_ASSOC)) {
            echo json_encode(3);
            exit;
        }
    }

    /* =================================================
       DUPLICATE CHECK - FUND
    ================================================= */

    if ($fund_selected) {

        $check = $pdo->prepare("
            SELECT id
            FROM staff_deduction
            WHERE staff_saving_id = ?
              AND repayment_type = 2
              AND staff_id = ?
              AND fund_month = ?
            LIMIT 1
        ");

        $check->execute([
            $staff_saving_id,
            $staff_profile_id,
            $fund_date
        ]);

        if ($check->fetch(PDO::FETCH_ASSOC)) {
            echo json_encode(3);
            exit;
        }
    }

    /* =================================================
       DUPLICATE CHECK - WITHDRAWAL
    ================================================= */

    if ($withdrawal_selected) {

        $check = $pdo->prepare("
            SELECT id
            FROM staff_deduction
            WHERE staff_saving_id = ?
              AND repayment_type = 2
              AND staff_id = ?
              AND withdrawal_month = ?
            LIMIT 1
        ");

        $check->execute([
            $staff_saving_id,
            $staff_profile_id,
            $withdrawal_date
        ]);

        if ($check->fetch(PDO::FETCH_ASSOC)) {
            echo json_encode(3);
            exit;
        }
    }

    /* =================================================
       INSERT SELECTED CARD DETAILS
    ================================================= */

    $stmt = $pdo->prepare("
        INSERT INTO staff_deduction (
            repayment_type,
            staff_saving_id,
            staff_id,
            deduction_amount,
            deduction_month,
            bal_amout,
            fund_month,
            fund_amount,
            fund_start_month,
            withdrawal_month,
            withdrawal_amount,
            insert_login_id,
            created_date
        ) VALUES (
            ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW()
        )
    ");

    $insert = $stmt->execute([
        $repayment_type,
        $staff_saving_id,
        $staff_profile_id,
        $deduction_amount,
        $deduction_date,
        $bal_amount,
        $fund_date,
        $fund_amount,
        $fund_start_date,
        $withdrawal_date,
        $withdrawal_amount,
        $user_id
    ]);

    echo json_encode($insert ? 1 : 0);

} catch (PDOException $e) {

    error_log("Staff Savings Error: " . $e->getMessage());
    echo json_encode(0);

} catch (Exception $e) {

    error_log("Staff Savings Error: " . $e->getMessage());
    echo json_encode(0);
}

$pdo = null;
?>
