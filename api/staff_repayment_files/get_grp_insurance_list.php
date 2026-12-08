
<?php
require "../../ajaxconfig.php";


$today = date('Y-m-d');
$currentMonth = date('Y-m-01');

$params = $_POST['params'] ?? [];
$staff_id = (int)($params['staff_id'] ?? 0);

$draw = (int)($_POST['draw'] ?? 1);
$start = max(0, (int)($_POST['start'] ?? 0));
$length = (int)($_POST['length'] ?? 10);

// Your serverSideTable function sends search as a string.
$searchInput = $_POST['search'] ?? '';

if (is_array($searchInput)) {
    $searchValue = trim($searchInput['value'] ?? '');
} else {
    $searchValue = trim((string)$searchInput);
}

try {

    if ($staff_id <= 0) {
        echo json_encode([
            'draw' => $draw,
            'recordsTotal' => 0,
            'recordsFiltered' => 0,
            'data' => []
        ]);
        exit;
    }

    /*
     * Base condition
     */
    $where = " WHERE gi.status = 0
               AND gis.staff_id = :staff_id ";

    $sqlParams = [
        ':staff_id' => $staff_id
    ];

    /*
     * DataTable search
     */
    if ($searchValue !== '') {

        $searchColumns = [
            'cc.company_name',
            'sc.staff_name',
            'gi.insurance_company',
            'gi.insurance_name',
            'gi.insurance_type',
            'gi.policy_number',
            'gi.pol_start_date',
            'gi.pol_end_date',
            'gis.premium_amount'
        ];

        $searchConditions = [];

        foreach ($searchColumns as $index => $searchColumn) {

            $placeholder = ':search' . ($index + 1);

            $searchConditions[] = "$searchColumn LIKE $placeholder";

            $sqlParams[$placeholder] = '%' . $searchValue . '%';
        }

        $where .= " AND (" . implode(' OR ', $searchConditions) . ")";
    }

    /*
     * Total records
     */
    $totalQuery = "
        SELECT COUNT(*)
        FROM group_insurance_staff gis
        INNER JOIN group_insurance gi
            ON gis.group_insurance_id = gi.id
        WHERE gi.status = 0
        AND gis.staff_id = :staff_id
    ";

    $totalStmt = $pdo->prepare($totalQuery);

    $totalStmt->execute([
        ':staff_id' => $staff_id
    ]);

    $recordsTotal = (int)$totalStmt->fetchColumn();

    /*
     * Filtered records
     */
    $filteredQuery = "
        SELECT COUNT(*)
        FROM group_insurance_staff gis
        INNER JOIN group_insurance gi
            ON gis.group_insurance_id = gi.id
        LEFT JOIN company_creation cc
            ON gi.company_id = cc.id
        LEFT JOIN staff_creation sc
            ON gis.staff_id = sc.id
        $where
    ";

    $filteredStmt = $pdo->prepare($filteredQuery);
    $filteredStmt->execute($sqlParams);

    $recordsFiltered = (int)$filteredStmt->fetchColumn();

    /*
     * Main query
     */
    $query = "
        SELECT
            gi.id AS insurance_id,
            cc.company_name,
            sc.staff_name,
            gi.insurance_company,
            gi.insurance_name,
            gi.insurance_type,
            gi.policy_number,
            gi.pol_start_date,
            gi.pol_end_date,
            gis.premium_amount,
            gis.id AS group_staff_id,
            gis.staff_id
        FROM group_insurance_staff gis
        INNER JOIN group_insurance gi
            ON gis.group_insurance_id = gi.id
        LEFT JOIN company_creation cc
            ON gi.company_id = cc.id
        LEFT JOIN staff_creation sc
            ON gis.staff_id = sc.id
        $where
        ORDER BY gis.id DESC
    ";

    $stmt = $pdo->prepare($query);
    $stmt->execute($sqlParams);

    $allRows = $stmt->fetchAll(PDO::FETCH_ASSOC);

    /*
     * Fetch Group Insurance deductions
     *
     * staff_grp_id = group_insurance.id
     */
    $deductionQuery = "
        SELECT
            staff_grp_id,
            DATE_FORMAT(deduction_month, '%Y-%m-01') AS deduction_month,
            SUM(deduction_amount) AS deduction_amount
        FROM staff_deduction
        WHERE repayment_type = 3
        AND staff_id = :staff_id
        GROUP BY
            staff_grp_id,
            DATE_FORMAT(deduction_month, '%Y-%m')
    ";

    $deductionStmt = $pdo->prepare($deductionQuery);

    $deductionStmt->execute([
        ':staff_id' => $staff_id
    ]);

    $deductions = [];

    while ($deduction = $deductionStmt->fetch(PDO::FETCH_ASSOC)) {

        // This is group_insurance.id
        $insuranceId = (int)$deduction['staff_grp_id'];

        $month = $deduction['deduction_month'];

        $deductions[$insuranceId][$month] =
            (float)$deduction['deduction_amount'];
    }

    /*
     * Calculate balance and repayment status
     */
    $data = [];

    foreach ($allRows as $index => $row) {

        // group_insurance.id
        $insuranceId = (int)$row['insurance_id'];

        // group_insurance_staff.id
        $groupStaffId = (int)$row['group_staff_id'];

        $totalContribution = (float)$row['premium_amount'];

        $balanceAmount = $totalContribution;

        $startMonth = '';

        if (!empty($row['pol_start_date'])) {
            $startMonth = date(
                'Y-m-01',
                strtotime($row['pol_start_date'])
            );
        }

        /*
         * Calculate month-wise deductions
         */
        if ($totalContribution <= 0 || empty($startMonth)) {

            $balanceAmount = 0;

        } else {

            $period = new DateTime($startMonth);
            $current = new DateTime($currentMonth);

            while ($period <= $current) {

                $deductionMonth = $period->format('Y-m-01');

                /*
                 * Check deduction using group_insurance.id
                 */
                if (
                    isset($deductions[$insuranceId]) &&
                    array_key_exists(
                        $deductionMonth,
                        $deductions[$insuranceId]
                    )
                ) {

                    $deductedAmount = (float)$deductions[$insuranceId][$deductionMonth];

                    $balanceAmount -= $deductedAmount;

                    if ($balanceAmount < 0) {
                        $balanceAmount = 0;
                    }

                } else {

                    /*
                     * If a previous month has no deduction,
                     * consider the remaining balance settled.
                     *
                     * Current month remains editable.
                     */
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

        /*
         * Repayment status
         */
        $repaymentStatus = ($balanceAmount <= 0)
            ? 'Completed'
            : 'Pending';

        /*
         * Policy status
         */
        $policyStatus = 'Active';

        if (
            !empty($row['pol_end_date']) &&
            $row['pol_end_date'] < $today
        ) {
            $policyStatus = 'Expired';
        }

        /*
         * Edit action
         *
         * Edit is available only when:
         * 1. Balance is greater than zero.
         * 2. Starting month has arrived.
         */
        $action = '';

        if (
            $balanceAmount > 0 &&
            !empty($startMonth) &&
            $startMonth <= $currentMonth
        ) {

            $action = "
                <span
                    class='icon-border_color groupInsuranceEditBtn'
                    data-value='{$insuranceId}'
                    style='cursor:pointer;'
                    title='Edit Deduction'>
                </span>
            ";
        }

        /*
         * Format dates
         */
        $startDate = !empty($row['pol_start_date'])
            ? date('d-m-Y', strtotime($row['pol_start_date']))
            : '';

        $endDate = !empty($row['pol_end_date'])
            ? date('d-m-Y', strtotime($row['pol_end_date']))
            : '';

        /*
         * DataTable row
         */
        $data[] = [
            $start + $index + 1,
            htmlspecialchars($row['company_name'] ?? ''),
            htmlspecialchars($row['staff_name'] ?? ''),
            htmlspecialchars($row['insurance_company'] ?? ''),
            htmlspecialchars($row['insurance_name'] ?? ''),
            htmlspecialchars($row['insurance_type'] ?? ''),
            htmlspecialchars($row['policy_number'] ?? ''),
            $startDate,
            $endDate,
            number_format($balanceAmount, 2),
            $policyStatus,
            $repaymentStatus,
            $action
        ];
    }

    /*
     * Pagination
     */
    if ($length != -1) {
        $pagedData = array_slice($data, $start, $length);
    } else {
        $pagedData = array_slice($data, $start);
    }

    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => $recordsTotal,
        'recordsFiltered' => $recordsFiltered,
        'data' => $pagedData
    ]);

} catch (PDOException $e) {

    echo json_encode([
        'draw' => $draw,
        'recordsTotal' => 0,
        'recordsFiltered' => 0,
        'data' => [],
        'error' => $e->getMessage()
    ]);
}
?>
