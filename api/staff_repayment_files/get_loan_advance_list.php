
<?php
require "../../ajaxconfig.php";
require "../../moneyFormatIndia.php";
@session_start();

$today = date('Y-m-d');
$currentMonth = date('Y-m');

/* DataTable Parameters */
$draw = (int)($_POST['draw'] ?? 0);
$start = max(0, (int)($_POST['start'] ?? 0));
$length = (int)($_POST['length'] ?? 10);

/* Filter Parameters */
$params = $_POST['params'] ?? [];

$company_id = (int)($params['company_id'] ?? 0);
$branch_id = (int)($params['branch_id'] ?? 0);
$department_id = (int)($params['department_id'] ?? 0);
$staff_id = (int)($params['staff_id'] ?? 0);

/* Search */
$search = trim($_POST['search']['value'] ?? '');

/* Sorting Columns - 14 HTML Columns */
$column = [
    'sl.id',
    'cc.company_name',
    'bc.branch_name',
    'd.department_name',
    'sc.staff_name',
    'sl.loan_amount',
    'sl.intrest_rate',
    'sl.due_period',
    'sl.total_intrest',
    'sl.due_amount',
    'sl.due_start_date',
    'sl.due_end_date',
    'sl.id',
    'sl.id'
];

$order_column_index = (int)($_POST['order'][0]['column'] ?? 0);
$order_direction = strtolower($_POST['order'][0]['dir'] ?? 'desc');
$order_direction = ($order_direction === 'asc') ? 'ASC' : 'DESC';
$order_by = $column[$order_column_index] ?? 'sl.id';

/* Main Query */
$baseQuery = "
    FROM staff_loan sl
    LEFT JOIN staff_creation sc
        ON sl.staff_id = sc.id
    INNER JOIN occupation_info oc
        ON oc.id = (
            SELECT oi.id
            FROM occupation_info oi
            WHERE oi.staff_profile_id = sl.staff_id
              AND oi.effective_from <= CURDATE()
            ORDER BY oi.effective_from DESC, oi.id DESC
            LIMIT 1
        )
    LEFT JOIN company_creation cc
        ON sc.company_id = cc.id
    LEFT JOIN branch_creation bc
        ON oc.branch_id = bc.id
    LEFT JOIN department_creation d
        ON oc.department = d.id
    WHERE 1=1
";

/* Filter Conditions */
$where = [];
$bind = [];

if ($company_id > 0) {
    $where[] = "sc.company_id = :company_id";
    $bind[':company_id'] = $company_id;
}

if ($branch_id > 0) {
    $where[] = "oc.branch_id = :branch_id";
    $bind[':branch_id'] = $branch_id;
}

if ($department_id > 0) {
    $where[] = "oc.department = :department_id";
    $bind[':department_id'] = $department_id;
}

if ($staff_id > 0) {
    $where[] = "sl.staff_id = :staff_id";
    $bind[':staff_id'] = $staff_id;
}

/* Search Conditions */
if ($search !== '') {

    $where[] = "(
        cc.company_name LIKE :search1
        OR bc.branch_name LIKE :search2
        OR d.department_name LIKE :search3
        OR sc.staff_name LIKE :search4
        OR sl.loan_amount LIKE :search5
        OR sl.intrest_rate LIKE :search6
        OR sl.due_period LIKE :search7
        OR sl.total_intrest LIKE :search8
        OR sl.due_amount LIKE :search9
        OR sl.due_start_date LIKE :search10
        OR sl.due_end_date LIKE :search11
    )";

    $searchValue = "%$search%";

    for ($i = 1; $i <= 11; $i++) {
        $bind[":search$i"] = $searchValue;
    }
}

$filterQuery = $baseQuery;

if (!empty($where)) {
    $filterQuery .= " AND " . implode(" AND ", $where);
}

/* Total Records */
$totalStmt = $pdo->prepare("SELECT COUNT(*) " . $baseQuery);
$totalStmt->execute();
$recordsTotal = (int)$totalStmt->fetchColumn();

/* Fetch Loan Records */
$dataQuery = "
    SELECT
        sl.*,
        cc.company_name,
        bc.branch_name,
        d.department_name,
        sc.staff_name
    " . $filterQuery . "
    ORDER BY $order_by $order_direction
";

$dataStmt = $pdo->prepare($dataQuery);
$dataStmt->execute($bind);
$loans = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

/* Fetch Deductions */
$deductions = [];
$loan_ids = array_column($loans, 'id');

if (!empty($loan_ids)) {

    $placeholders = implode(',', array_fill(0, count($loan_ids), '?'));

    $deductionQuery = "
        SELECT staff_loan_id, deduction_month, deduction_amount
        FROM staff_deduction
        WHERE staff_loan_id IN ($placeholders)
          AND deduction_month < DATE_FORMAT(
              DATE_ADD(CURDATE(), INTERVAL 1 MONTH), '%Y-%m-01'
          ) AND repayment_type = 1
        ORDER BY deduction_month ASC
    ";

    $deductionStmt = $pdo->prepare($deductionQuery);
    $deductionStmt->execute($loan_ids);

    while ($deduction = $deductionStmt->fetch(PDO::FETCH_ASSOC)) {
        $loanId = $deduction['staff_loan_id'];
        $month = date('Y-m', strtotime($deduction['deduction_month']));

        $deductions[$loanId][$month] = (float)$deduction['deduction_amount'];
    }
}

/* Calculate Loan Balance */
$staff_Loan_list = [];

foreach ($loans as $staffLoan) {

    $loan_id = (int)$staffLoan['id'];

    $totalPayable = (float)$staffLoan['loan_amount']
        + (float)$staffLoan['total_intrest'];

    $balance = $totalPayable;
    $loanDeductions = $deductions[$loan_id] ?? [];

    if (
        !empty($staffLoan['due_start_date']) &&
        $staffLoan['due_start_date'] != '0000-00-00'
    ) {

        $startMonth = new DateTime(
            date('Y-m-01', strtotime($staffLoan['due_start_date']))
        );

        $currentDate = new DateTime(date('Y-m-01'));

        while ($startMonth <= $currentDate && $balance > 0) {

            $month = $startMonth->format('Y-m');

            if ($month < $currentMonth) {

                $amount = array_key_exists($month, $loanDeductions)
                    ? $loanDeductions[$month]
                    : (float)$staffLoan['due_amount'];

                $balance = max(0, $balance - $amount);
            } elseif ($month === $currentMonth) {

                if (array_key_exists($month, $loanDeductions)) {
                    $balance = max(0, $balance - $loanDeductions[$month]);
                }
            }

            $startMonth->modify('+1 month');
        }
    }

    $balance = round($balance, 2);

    if ($balance <= 0) {
        continue;
    }

    $staffLoan['balance_amount'] = $balance;
    $staff_Loan_list[] = $staffLoan;
}

/* Filtered Records */
$recordsFiltered = count($staff_Loan_list);

/* Pagination */
if ($length != -1) {
    $staff_Loan_list = array_slice($staff_Loan_list, $start, $length);
}

/* Prepare DataTable Output */
$data = [];
$sno = $start + 1;

foreach ($staff_Loan_list as $row) {

    $id = (int)$row['id'];

    $sub_array = [];

    // 1. S.No
    $sub_array[] = $sno++;

    // 2. Company Name
    $sub_array[] = htmlspecialchars($row['company_name'] ?? '');

    // 3. Branch
    $sub_array[] = htmlspecialchars($row['branch_name'] ?? '');

    // 4. Department
    $sub_array[] = htmlspecialchars($row['department_name'] ?? '');

    // 5. Staff Name
    $sub_array[] = htmlspecialchars($row['staff_name'] ?? '');

    // 6. Loan Amount
    $sub_array[] = moneyFormatIndia($row['loan_amount']);

    // 7. Interest Rate
    $sub_array[] = $row['intrest_rate'];

    // 8. Due Period
    $sub_array[] = $row['due_period'];

    // 9. Total Interest
    $sub_array[] = moneyFormatIndia($row['total_intrest']);

    // 10. Due Amount
    $sub_array[] = moneyFormatIndia($row['due_amount']);

    // 11. Due Start Date
    $sub_array[] = (
        !empty($row['due_start_date']) &&
        $row['due_start_date'] != '0000-00-00'
    ) ? date('d-m-Y', strtotime($row['due_start_date'])) : '-';

    // 12. Due End Date
    $sub_array[] = (
        !empty($row['due_end_date']) &&
        $row['due_end_date'] != '0000-00-00'
    ) ? date('d-m-Y', strtotime($row['due_end_date'])) : '-';

    // 13. Balance Amount
    $sub_array[] = moneyFormatIndia($row['balance_amount']);

    // 14. Action
    $sub_array[] = "<span class='icon-border_color staffLoanActionBtn'
    data-value='{$id}' style='cursor:pointer;'></span>";

    $data[] = $sub_array;
}

/* Final JSON Response */
echo json_encode([
    'draw' => $draw,
    'recordsTotal' => $recordsTotal,
    'recordsFiltered' => $recordsFiltered,
    'data' => $data
]);
?>
