<?php
require '../../ajaxconfig.php';
@session_start();

$model_savings_amount = $_POST['model_savings_amount'] ?? '';
$model_effective_month = $_POST['model_effective_month'] ?? '';
$savings_id = $_POST['savings_id'] ?? '';
$effective_month_id = $_POST['effective_month_id'] ?? '';

$user_id = $_SESSION['user_id'] ?? 0;

$result = 0;

try {

    // Convert YYYY-MM to YYYY-MM-01
    if (!empty($model_effective_month)) {
        $model_effective_month .= '-01';
    }

    if ($effective_month_id == '') {

        // Check duplicate effective month (INSERT ONLY)
        $check = $pdo->prepare("
            SELECT id 
            FROM savings_effective_month
            WHERE employee_savings_id = ?
              AND effective_month = ?
            LIMIT 1
        ");

        $check->execute([
            $savings_id,
            $model_effective_month
        ]);

        if ($check->fetch(PDO::FETCH_ASSOC)) {

            // Duplicate effective month found
            $result = 3;

        } else {

            // INSERT
            $stmt = $pdo->prepare("
                INSERT INTO savings_effective_month
                (
                    employee_savings_id,
                    savings_amount,
                    effective_month,
                    insert_login_id,
                    created_date
                )
                VALUES (?, ?, ?, ?, NOW())
            ");

            $qry1 = $stmt->execute([
                $savings_id,
                $model_savings_amount,
                $model_effective_month,
                $user_id
            ]);

            if ($qry1) {
                $result = 1;
            }
        }

    } else {

        // UPDATE - no duplicate check here
        $stmt = $pdo->prepare("
            UPDATE savings_effective_month
            SET
                employee_savings_id = ?,
                savings_amount = ?,
                effective_month = ?,
                insert_login_id = ?,
                created_date = NOW()
            WHERE id = ?
        ");

        $qry1 = $stmt->execute([
            $savings_id,
            $model_savings_amount,
            $model_effective_month,
            $user_id,
            $effective_month_id
        ]);

        if ($qry1) {
            $result = 2;
        }
    }

} catch (Exception $e) {

    error_log("Savings Effective Month Insert/Update Error: " . $e->getMessage());
    $result = 0;
}

$pdo = null;

echo json_encode($result);
?>