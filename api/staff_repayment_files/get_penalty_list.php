
<?php
require "../../ajaxconfig.php";
require "../../moneyFormatIndia.php";

@session_start();

$today = date('Y-m-d');
$current_month = date('Y-m-01');

/* DataTable Parameters */
$draw = (int)($_POST['draw'] ?? 0);
$start = max(0, (int)($_POST['start'] ?? 0));
$length = (int)($_POST['length'] ?? 10);

if ($length == 0) {
    $length = 10;
}

/* Filter Parameters */
$params = $_POST['params'] ?? [];
$staff_id = (int)($params['staff_id'] ?? 0);

/* Search */
$search = '';

if (isset($_POST['search'])) {
    if (is_array($_POST['search'])) {
        $search = trim($_POST['search']['value'] ?? '');
    } else {
        $search = trim($_POST['search']);
    }
}

/* Sorting Columns */
$column = [
    'sp.id',
    'cc.company_name',
    'sc.staff_name',
    'bc.branch_name',
    'dc.department_name',
    'tc.team_name',
    'dg.designation',
    'sp.penalty_type',
    'sp.penalty_amount',
    'sp.ded_frm_salary',
    'sp.ded_start_month',
    'sp.penalty_amount',
    'sp.id'
];

$order_column_index = (int)($_POST['order'][0]['column'] ?? 0);

$order_direction = strtolower($_POST['order'][0]['dir'] ?? 'desc');
$order_direction = ($order_direction === 'asc') ? 'ASC' : 'DESC';

$order_by = $column[$order_column_index] ?? 'sp.id';

/* Main Query */
$baseQuery = "
    FROM staff_penalty sp

    LEFT JOIN staff_creation sc
        ON sp.staff_id = sc.id

    LEFT JOIN company_creation cc
        ON sp.company_id = cc.id

    LEFT JOIN occupation_info oc
        ON oc.id = (
            SELECT oi.id
            FROM occupation_info oi
            WHERE oi.staff_profile_id = sp.staff_id
              AND oi.effective_from <= CURDATE()
            ORDER BY oi.effective_from DESC, oi.id DESC
            LIMIT 1
        )

    LEFT JOIN branch_creation bc
        ON oc.branch_id = bc.id

    LEFT JOIN department_creation dc
        ON oc.department = dc.id

    LEFT JOIN team_name_creation tc
        ON oc.team = tc.id

    LEFT JOIN designation_creation dg
        ON oc.designation = dg.id

    WHERE sp.status = 0 and sp.ded_frm_salary = 1
";

/* Filter Conditions */
$where = [];
$bind = [];

if ($staff_id > 0) {
    $where[] = "sp.staff_id = :staff_id";
    $bind[':staff_id'] = $staff_id;
}

/* Search Conditions */
if ($search !== '') {
    $where[] = "(
        cc.company_name LIKE :search
        OR sc.staff_name LIKE :search
        OR bc.branch_name LIKE :search
        OR dc.department_name LIKE :search
        OR tc.team_name LIKE :search
        OR dg.designation LIKE :search
        OR sp.penalty_type LIKE :search
        OR sp.penalty_amount LIKE :search
        OR sp.ded_amount LIKE :search
        OR sp.ded_start_month LIKE :search
    )";

    $bind[':search'] = "%$search%";
}

$filterQuery = $baseQuery;

if (!empty($where)) {
    $filterQuery .= " AND " . implode(" AND ", $where);
}

/* Total Records */
$totalQuery = "SELECT COUNT(*) " . $baseQuery;

$totalStmt = $pdo->prepare($totalQuery);
$totalStmt->execute();

$recordsTotal = (int)$totalStmt->fetchColumn();

/* Filtered Records */
$filteredQuery = "SELECT COUNT(*) " . $filterQuery;

$filteredStmt = $pdo->prepare($filteredQuery);
$filteredStmt->execute($bind);

$recordsFiltered = (int)$filteredStmt->fetchColumn();

/* Fetch Records */
$dataQuery = "
    SELECT
        sp.*,
        sc.staff_name,
        cc.company_name,
        bc.branch_name,
        dc.department_name,
        tc.team_name,
        dg.designation
    " . $filterQuery . "
    ORDER BY $order_by $order_direction
";

if ($length != -1) {
    $dataQuery .= " LIMIT $start, $length";
}

$dataStmt = $pdo->prepare($dataQuery);
$dataStmt->execute($bind);

$result = $dataStmt->fetchAll(PDO::FETCH_ASSOC);

$deductions = [];

$penalty_ids = array_values(array_unique(array_map(
    'intval',
    array_column($result, 'id')
)));

if (!empty($penalty_ids) && $staff_id > 0) {

    $placeholders = implode(',', array_fill(0, count($penalty_ids), '?'));

    $deductionQuery = "
        SELECT
            staff_penalty_id,
            SUM(deduction_amount) AS total_deduction

        FROM staff_deduction

        WHERE repayment_type = 5
          AND staff_id = ?
          AND staff_penalty_id IN ($placeholders)

        GROUP BY staff_penalty_id
    ";

    $deductionStmt = $pdo->prepare($deductionQuery);

    $deductionStmt->execute([
        $staff_id,
        ...$penalty_ids
    ]);

    while ($deduction = $deductionStmt->fetch(PDO::FETCH_ASSOC)) {

        $penaltyId = (int)$deduction['staff_penalty_id'];

        $deductions[$penaltyId] = (float)$deduction['total_deduction'];
    }
}
/* Prepare DataTable Output */
$data = [];
$sno = $start + 1;

foreach ($result as $row) {

    $sub_array = [];

    $id = (int)$row['id'];

    $penalty_amount = (float)$row['penalty_amount'];
    $ded_amount = (float)$row['ded_amount'];

    $ded_frm_salary = (int)$row['ded_frm_salary'];
    $ded_start_month = $row['ded_start_month'];

    /* Calculate Monthly Deductions */
    /* Calculate Monthly Deductions */
    $deducted_amount = 0;
    $individual_deduction = (float)($deductions[$id] ?? 0);

    if (
        $ded_frm_salary == 1 &&
        $ded_amount > 0 &&
        !empty($ded_start_month) &&
        $ded_start_month != '0000-00-00' &&
        $ded_start_month <= $current_month
    ) {
        $start_date = new DateTime(date('Y-m-01', strtotime($ded_start_month)));
        $current_date = new DateTime($current_month);

        $date_diff = $start_date->diff($current_date);

        // Include the starting month
        $completed_months = ($date_diff->y * 12) + $date_diff->m + 1;

        $deducted_amount = $completed_months * $ded_amount;

        // Do not deduct more than the penalty amount
        $deducted_amount = min($deducted_amount, $penalty_amount);
    }

    /* Calculate Remaining Balance */
    $repayment_balance = max(
        0,
        $penalty_amount - $deducted_amount - $individual_deduction
    );

    /* S.No */
    $sub_array[] = $sno++;

    /* Company */
    $sub_array[] = $row['company_name'] ?? '';

    /* Staff */
    $sub_array[] = $row['staff_name'] ?? '';

    /* Branch */
    $sub_array[] = $row['branch_name'] ?? '';

    /* Department */
    $sub_array[] = $row['department_name'] ?? '';

    /* Team */
    $sub_array[] = $row['team_name'] ?? '';

    /* Designation */
    $sub_array[] = $row['designation'] ?? '';

    /* Penalty Type */
    $sub_array[] = htmlspecialchars($row['penalty_type'] ?? '');

    /* Penalty Amount */
    $sub_array[] = moneyFormatIndia($penalty_amount);

    /* Deduct From Salary */
    $sub_array[] = ($ded_frm_salary == 1) ? 'Yes' : 'No';

    /* Deduct Start Month */
    $sub_array[] = (
        !empty($ded_start_month) && $ded_start_month != '0000-00-00'
    ) ? date('M Y', strtotime($ded_start_month)) : '-';

    /* Balance */
    $sub_array[] = moneyFormatIndia($repayment_balance);

    /* Action */
    if ($repayment_balance > 0) {

        $edit_button = "
            <span class='icon-border_color editPenaltyBtn'
                data-id='{$id}'
                data-bal='{$repayment_balance}'
                title='Edit Penalty'>
            </span>
        ";
    } else {

        $edit_button = "
            <span class='text-muted'
                title='Penalty Completed'>
                <i class='fa fa-ban'></i>
            </span>
        ";
    }

    $sub_array[] = $edit_button;

    $data[] = $sub_array;
}

/* JSON Response */
echo json_encode([
    'draw' => $draw,
    'recordsTotal' => $recordsTotal,
    'recordsFiltered' => $recordsFiltered,
    'data' => $data
]);

$pdo = null;
?>
