
<?php
include('../../ajaxconfig.php');

$savings_id = isset($_POST['savings_id']) ? (int)$_POST['savings_id'] : 0;

try {

    if ($savings_id <= 0) {
        echo json_encode([
            "status" => "error",
            "message" => "Invalid savings ID"
        ]);
        exit;
    }

    // -----------------------------------------
    // 1. Fetch Savings Interest Rate
    // -----------------------------------------

    $selectRate = $pdo->prepare("
        SELECT int_rate_per_month
        FROM employee_savings
        WHERE id = ?
    ");

    $selectRate->execute([$savings_id]);

    $savingsInfo = $selectRate->fetch(PDO::FETCH_ASSOC);

    if (!$savingsInfo) {
        echo json_encode([
            "status" => "error",
            "message" => "Savings record not found"
        ]);
        exit;
    }

    $interestRate = (float)$savingsInfo['int_rate_per_month'];

    // -----------------------------------------
    // 2. Fetch Effective Month Savings
    // -----------------------------------------

    $selectSavings = $pdo->prepare("
        SELECT
            effective_month,
            savings_amount
        FROM savings_effective_month
        WHERE employee_savings_id = ?
        ORDER BY effective_month ASC
    ");

    $selectSavings->execute([$savings_id]);

    $effectiveRecords = $selectSavings->fetchAll(PDO::FETCH_ASSOC);

    if (empty($effectiveRecords)) {
        echo json_encode([
            "status" => "success",
            "interest_rate" => $interestRate,
            "records" => []
        ]);
        exit;
    }

    // -----------------------------------------
    // 3. Create Effective Month Map
    // -----------------------------------------

    $savingsMap = [];

    foreach ($effectiveRecords as $row) {

        $effectiveMonth = date(
            'Y-m',
            strtotime($row['effective_month'])
        );

        $savingsMap[$effectiveMonth] = (float)$row['savings_amount'];
    }

    // -----------------------------------------
    // 4. Get First Savings Month
    // -----------------------------------------

    $firstMonth = date(
        'Y-m',
        strtotime($effectiveRecords[0]['effective_month'])
    );

    $startDate = new DateTime($firstMonth . '-01');

    // Current month
    $currentDate = new DateTime(date('Y-m-01'));

    // -----------------------------------------
    // 5. Initialize Calculation Variables
    // -----------------------------------------

    $monthlySavings = 0;

    $principalAmount = 0;
    $totalInterest = 0;
    $previousPrincipal = 0;

    $withdrawalAmount = 0;
    $balanceAmount = 0;

    $sno = 1;

    $records = [];

    // -----------------------------------------
    // 6. Monthly Calculation Loop
    // -----------------------------------------

    while ($startDate <= $currentDate) {

        $effectiveMonth = $startDate->format('Y-m');

        // Update savings amount when effective month changes
        if (array_key_exists($effectiveMonth, $savingsMap)) {
            $monthlySavings = $savingsMap[$effectiveMonth];
        }

        // -------------------------------------
        // Monthly Interest Calculation
        // Interest on previous month's principal
        // -------------------------------------

        $monthlyInterest = 0;

        if ($sno > 1) {
            $monthlyInterest = $previousPrincipal * ($interestRate / 100);
        }

        // Accumulate interest
        $totalInterest += $monthlyInterest;

        // -------------------------------------
        // Principal Calculation
        // -------------------------------------

        $principalAmount += $monthlySavings;

        // -------------------------------------
        // Total Amount
        // -------------------------------------

        $totalAmount = $principalAmount + $totalInterest;

        // -------------------------------------
        // Withdrawal
        // -------------------------------------

        $withdrawalAmount = 0;

        // -------------------------------------
        // Final Balance
        // -------------------------------------

        $balanceAmount = $totalAmount - $withdrawalAmount;

        // -------------------------------------
        // Display Month
        // -------------------------------------

        $displayMonth = $startDate->format('M Y');

        // -------------------------------------
        // Store Calculated Row
        // -------------------------------------

        $records[] = [
            "sno" => $sno,
            "effective_month" => $effectiveMonth,
            "display_month" => $displayMonth,
            "monthly_savings" => round($monthlySavings, 2),
            "principal_amount" => round($principalAmount, 2),
            "monthly_interest" => round($monthlyInterest, 2),
            "total_interest" => round($totalInterest, 2),
            "total_amount" => round($totalAmount, 2),
            "withdrawal_amount" => round($withdrawalAmount, 2),
            "balance_amount" => round($balanceAmount, 2)
        ];

        // Previous principal for next month's interest
        $previousPrincipal = $principalAmount;

        $sno++;

        // Move to next month
        $startDate->modify('+1 month');
    }

    // -----------------------------------------
    // 7. Return Final Response
    // -----------------------------------------

    echo json_encode([
        "status" => "success",
        "interest_rate" => $interestRate,
        "records" => $records
    ]);

} catch (Exception $e) {

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
