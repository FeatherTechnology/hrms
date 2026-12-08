
<?php
require '../../ajaxconfig.php';

header('Content-Type: application/json');

$id = (int)($_POST['id'] ?? 0);
$staff_id = (int)($_POST['staff_id'] ?? 0);

if ($id <= 0 || $staff_id <= 0) {
    echo json_encode([
        'staff' => [],
        'ctc' => [],
        'balance_amount' => '0.00',
        'repayment_status' => 'Completed'
    ]);
    exit;
}

try {

    // Fetch Group Insurance details
    $stmt = $pdo->prepare("
        SELECT *
        FROM group_insurance
        WHERE id = :id
    ");

    $stmt->execute([':id' => $id]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    if (empty($result)) {
        echo json_encode([
            'staff' => [],
            'ctc' => [],
            'balance_amount' => '0.00',
            'repayment_status' => 'Completed'
        ]);
        exit;
    }

    // Fetch selected staff mapping
    $insuranceQry = $pdo->prepare("
        SELECT *
        FROM group_insurance_staff
        WHERE group_insurance_id = :id
        AND staff_id = :staff_id
        LIMIT 1
    ");

    $insuranceQry->execute([
        ':id' => $id,
        ':staff_id' => $staff_id
    ]);

    $insuranceData = $insuranceQry->fetch(PDO::FETCH_ASSOC) ?: [];

    if (empty($insuranceData)) {
        echo json_encode([
            'staff' => $result,
            'ctc' => [],
            'balance_amount' => '0.00',
            'repayment_status' => 'Completed'
        ]);
        exit;
    }

    // Employee contribution
    $totalContribution = (float)$insuranceData['premium_amount'];

    // Deduction starting month
    $startMonth = !empty($result['pol_start_date'])
        ? date('Y-m-01', strtotime($result['pol_start_date']))
        : '';

    $currentMonth = date('Y-m-01');

    $balanceAmount = $totalContribution;

    // Fetch deductions for selected staff and insurance
    $deductionQry = $pdo->prepare("
        SELECT
            DATE_FORMAT(deduction_month, '%Y-%m-01') AS deduction_month,
            SUM(deduction_amount) AS deduction_amount
        FROM staff_deduction
        WHERE repayment_type = 3
        AND staff_id = :staff_id
        AND staff_grp_id = :insurance_id
        GROUP BY DATE_FORMAT(deduction_month, '%Y-%m')
    ");

    $deductionQry->execute([
        ':staff_id' => $staff_id,
        ':insurance_id' => $id
    ]);

    $deductions = [];

    while ($deduction = $deductionQry->fetch(PDO::FETCH_ASSOC)) {

        $month = $deduction['deduction_month'];

        $deductions[$month] = (float)$deduction['deduction_amount'];
    }

    // Calculate balance
    if ($totalContribution <= 0 || empty($startMonth)) {

        $balanceAmount = 0;

    } else {

        $period = new DateTime($startMonth);
        $current = new DateTime($currentMonth);

        while ($period <= $current) {

            $deductionMonth = $period->format('Y-m-01');

            if (array_key_exists($deductionMonth, $deductions)) {

                $balanceAmount -= $deductions[$deductionMonth];

                if ($balanceAmount < 0) {
                    $balanceAmount = 0;
                }

            } else {

                // Previous month without deduction = settled
                if ($deductionMonth < $currentMonth) {
                    $balanceAmount = 0;
                }
            }

            if ($balanceAmount <= 0) {
                break;
            }

            $period->modify('+1 month');
        }
    }

    $balanceAmount = max(0, $balanceAmount);

    $repaymentStatus = ($balanceAmount <= 0)
        ? 'Completed'
        : 'Pending';

    // Add selected staff details
    $insuranceData['balance_amount'] = number_format(
        $balanceAmount,
        2,
        '.',
        ''
    );

    $insuranceData['repayment_status'] = $repaymentStatus;

    echo json_encode([
        'staff' => $result,
        'ctc' => $insuranceData,
        'balance_amount' =>$balanceAmount,
        'repayment_status' => $repaymentStatus
    ]);

} catch (PDOException $e) {

    echo json_encode([
        'staff' => [],
        'ctc' => [],
        'balance_amount' => '0.00',
        'repayment_status' => 'Completed',
        'error' => $e->getMessage()
    ]);
}

$pdo = null;
?>
