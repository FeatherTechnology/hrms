
<?php

require "../../ajaxconfig.php";
require "../../moneyFormatIndia.php";

@session_start();

$today = date('Y-m-d');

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
    'ii.id',
    'sc.staff_name',
    'ii.insurance_company',
    'ii.insurance_name',
    'ii.insurance_type',
    'ii.coverage_type',
    'ii.policy_holder',
    'ii.pol_start_date',
    'ii.pol_end_date',
    'ii.premium_amount',
    'ii.emp_contribution',
    'ii.employer_contribution',
    'ii.id',
    'ii.pol_end_date',
    'ii.id',
    'ii.id'
];

$order_column_index = (int)($_POST['order'][0]['column'] ?? 0);

$order_direction = strtolower($_POST['order'][0]['dir'] ?? 'desc');
$order_direction = ($order_direction === 'asc') ? 'ASC' : 'DESC';

$order_by = $column[$order_column_index] ?? 'ii.id';

/* Main Query */
$baseQuery = "
    FROM individual_insurance ii

    LEFT JOIN staff_creation sc
        ON ii.staff_id = sc.id

    INNER JOIN occupation_info oc
        ON oc.id = (
            SELECT oi.id
            FROM occupation_info oi
            WHERE oi.staff_profile_id = ii.staff_id
              AND oi.effective_from <= CURDATE()
            ORDER BY oi.effective_from DESC, oi.id DESC
            LIMIT 1
        )

    WHERE ii.status = 0
";

/* Filter Conditions */
$where = [];
$bind = [];

if ($staff_id > 0) {
    $where[] = "ii.staff_id = :staff_id";
    $bind[':staff_id'] = $staff_id;
}

/* Search Conditions */
if ($search !== '') {

    $where[] = "(
        sc.staff_name LIKE :search
        OR ii.insurance_company LIKE :search
        OR ii.insurance_name LIKE :search
        OR ii.insurance_type LIKE :search
        OR ii.policy_number LIKE :search
        OR ii.pol_start_date LIKE :search
        OR ii.pol_end_date LIKE :search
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
        ii.*,
        sc.staff_name
    " . $filterQuery . "
    ORDER BY $order_by $order_direction
";

if ($length != -1) {
    $dataQuery .= " LIMIT $start, $length";
}

$dataStmt = $pdo->prepare($dataQuery);
$dataStmt->execute($bind);

$result = $dataStmt->fetchAll(PDO::FETCH_ASSOC);


/* =====================================================
   GET FAMILY MEMBER IDs
===================================================== */

$family_ids = [];

foreach ($result as $row) {

    $holders = explode(',', $row['policy_holder'] ?? '');

    foreach ($holders as $holder) {

        $holder = trim($holder);

        if (strpos($holder, 'family_') === 0) {

            $family_id = (int)str_replace('family_', '', $holder);

            if ($family_id > 0) {
                $family_ids[] = $family_id;
            }
        }
    }
}


/* =====================================================
   FETCH FAMILY MEMBER NAMES
===================================================== */

$family_names = [];

$family_ids = array_values(array_unique($family_ids));

if (!empty($family_ids)) {

    $placeholders = implode(',', array_fill(0, count($family_ids), '?'));

    $familyQuery = "
        SELECT id, fam_name
        FROM family_info
        WHERE id IN ($placeholders)
    ";

    $familyStmt = $pdo->prepare($familyQuery);
    $familyStmt->execute($family_ids);

    while ($family = $familyStmt->fetch(PDO::FETCH_ASSOC)) {

        $family_names[$family['id']] = $family['fam_name'];
    }
}


/* =====================================================
   FETCH INDIVIDUAL INSURANCE DEDUCTIONS
===================================================== */

$deductions = [];

$insurance_ids = array_values(array_unique(array_map(
    'intval',
    array_column($result, 'id')
)));

if (!empty($insurance_ids) && $staff_id > 0) {

    $placeholders = implode(',', array_fill(0, count($insurance_ids), '?'));

    $deductionQuery = "
        SELECT
            staff_individual_id,
            SUM(deduction_amount) AS total_deduction

        FROM staff_deduction

        WHERE repayment_type = 4
          AND staff_id = ?
          AND staff_individual_id IN ($placeholders)

        GROUP BY staff_individual_id
    ";

    $deductionStmt = $pdo->prepare($deductionQuery);

    $deductionStmt->execute([
        $staff_id,
        ...$insurance_ids
    ]);

    while ($deduction = $deductionStmt->fetch(PDO::FETCH_ASSOC)) {

        $insuranceId = (int)$deduction['staff_individual_id'];

        $deductions[$insuranceId] = (float)$deduction['total_deduction'];
    }
}


/* =====================================================
   PREPARE DATATABLE OUTPUT
===================================================== */

$data = [];
$sno = $start + 1;

foreach ($result as $row) {

    $sub_array = [];

    $id = (int)$row['id'];

    $staff_name = $row['staff_name'] ?? '';

    /* S.No */
    $sub_array[] = $sno++;


    /* Staff Name */
    $sub_array[] = htmlspecialchars($staff_name, ENT_QUOTES, 'UTF-8');


    /* Insurance Details */
    $sub_array[] = htmlspecialchars($row['insurance_company'] ?? '', ENT_QUOTES, 'UTF-8');

    $sub_array[] = htmlspecialchars($row['insurance_name'] ?? '', ENT_QUOTES, 'UTF-8');

    $sub_array[] = htmlspecialchars($row['insurance_type'] ?? '', ENT_QUOTES, 'UTF-8');


    /* Coverage Type */
    $coverage_type = (int)($row['coverage_type'] ?? 0);

    if ($coverage_type == 1) {
        $coverage_label = 'Individual';
    } elseif ($coverage_type == 2) {
        $coverage_label = 'Group';
    } else {
        $coverage_label = '-';
    }

    $sub_array[] = $coverage_label;


    /* Policy Holder Names */
    $policy_holders = [];

    $holders = explode(',', $row['policy_holder'] ?? '');

    foreach ($holders as $holder) {

        $holder = trim($holder);

        if (strpos($holder, 'staff_') === 0) {

            if ($staff_name !== '') {
                $policy_holders[] = $staff_name;
            }

        } elseif (strpos($holder, 'family_') === 0) {

            $family_id = (int)str_replace('family_', '', $holder);

            if (isset($family_names[$family_id])) {
                $policy_holders[] = $family_names[$family_id];
            }
        }
    }

    /* Individual Coverage Fallback */
    if (
        empty($policy_holders) &&
        $coverage_type == 1 &&
        $staff_name !== ''
    ) {
        $policy_holders[] = $staff_name;
    }

    $policy_holders = array_unique($policy_holders);

    $sub_array[] = htmlspecialchars(
        implode(', ', $policy_holders),
        ENT_QUOTES,
        'UTF-8'
    );


    /* Policy Dates */
    $policy_start_date = $row['pol_start_date'] ?? '';
    $policy_end_date = $row['pol_end_date'] ?? '';

    $formatted_start_date = (
        !empty($policy_start_date) &&
        $policy_start_date != '0000-00-00'
    ) ? date('d-m-Y', strtotime($policy_start_date)) : '-';

    $formatted_end_date = (
        !empty($policy_end_date) &&
        $policy_end_date != '0000-00-00'
    ) ? date('d-m-Y', strtotime($policy_end_date)) : '-';

    $sub_array[] = $formatted_start_date;
    $sub_array[] = $formatted_end_date;


    /* Premium and Contributions */
    $premium_amount = moneyFormatIndia($row['premium_amount'] ?? 0);

    $emp_contribution = moneyFormatIndia($row['emp_contribution'] ?? 0);

    $employer_contribution = moneyFormatIndia($row['employer_contribution'] ?? 0);

    $sub_array[] = $premium_amount;
    $sub_array[] = $emp_contribution;
    $sub_array[] = $employer_contribution;


    /* =================================================
       REPAYMENT BALANCE
    ================================================= */

    // Total repayment amount
    $total_deduction = (float)($row['total_deduction'] ?? 0);

    // Fallback to employee contribution
    if ($total_deduction <= 0) {
        $total_deduction = (float)($row['emp_contribution'] ?? 0);
    }

    // Monthly deduction
    $monthly_deduction = (float)($row['monthly_deduction'] ?? 0);

    $completed_months = 0;

    if (
        !empty($policy_start_date) &&
        $policy_start_date != '0000-00-00' &&
        $today >= $policy_start_date &&
        $monthly_deduction > 0
    ) {

        $start_date = new DateTime($policy_start_date);

        $today_date = new DateTime($today);

        $date_diff = $start_date->diff($today_date);

        $completed_months = ($date_diff->y * 12) + $date_diff->m;
    }

    // Calculated monthly deduction
    $deducted_amount = $completed_months * $monthly_deduction;

    // Actual individual insurance deduction from staff_deduction
    // staff_individual_id = individual_insurance.id
    $individual_deduction = (float)($deductions[$id] ?? 0);

    // Final repayment balance
    $repayment_balance = max(
        0,
        $total_deduction - $deducted_amount - $individual_deduction
    );

    $sub_array[] = moneyFormatIndia($repayment_balance);


    /* Staff Profile Button */
    $staff_id_value = (int)$row['staff_id'];



    /* Policy Status */
    if (
        !empty($policy_end_date) &&
        $policy_end_date != '0000-00-00' &&
        $policy_end_date < $today
    ) {

        $policy_status = "Expired";

    } else {

        $policy_status = "Active";
    }

    $sub_array[] = $policy_status;


    /* Repayment Status */
    if ($repayment_balance <= 0) {

        $repayment_status = "Completed";

    } else {

        $repayment_status = "Pending";
    }

    $sub_array[] = $repayment_status;


     /* Action Buttons */
    if ($repayment_balance > 0) {
        $edit_button = "<span class='icon-border_color individualInsuranceEditBtn'
        data-id='{$id}'
        data-bal='{$repayment_balance}'></span>
";
    } else {
        $edit_button = "
            <span class='text-muted'
                title='Repayment Completed'
                data-bal='0'>
                <i class='fa fa-ban'></i>
            </span>
        ";
    }

    $sub_array[] = $edit_button;

    $data[] = $sub_array;
}


/* =====================================================
   FINAL JSON RESPONSE
===================================================== */

echo json_encode([
    'draw' => $draw,
    'recordsTotal' => $recordsTotal,
    'recordsFiltered' => $recordsFiltered,
    'data' => $data
]);

?>
