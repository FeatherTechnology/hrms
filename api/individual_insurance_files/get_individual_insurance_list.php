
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

$company_id = (int)($params['company_id'] ?? 0);
$branch_id = (int)($params['branch_id'] ?? 0);
$department_id = (int)($params['department_id'] ?? 0);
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
   FETCH FAMILY MEMBER IDS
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

if (!empty($insurance_ids)) {

    $placeholders = implode(',', array_fill(0, count($insurance_ids), '?'));

    $deductionQuery = "
        SELECT
            staff_individual_id,
            SUM(deduction_amount) AS total_deduction
        FROM staff_deduction
        WHERE repayment_type = 4
          AND staff_individual_id IN ($placeholders)
        GROUP BY staff_individual_id
    ";

    $deductionStmt = $pdo->prepare($deductionQuery);
    $deductionStmt->execute($insurance_ids);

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
    $sub_array[] = $staff_name;

    /* Insurance Details */
    $sub_array[] = $row['insurance_company'] ?? '';
    $sub_array[] = $row['insurance_name'] ?? '';
    $sub_array[] = $row['insurance_type'] ?? '';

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
    if (empty($policy_holders) && $coverage_type == 1 && $staff_name !== '') {
        $policy_holders[] = $staff_name;
    }

    $policy_holders = array_unique($policy_holders);

    $sub_array[] = htmlspecialchars(implode(', ', $policy_holders));

    /* Policy Dates */
    $policy_start_date = $row['pol_start_date'] ?? '';
    $policy_end_date = $row['pol_end_date'] ?? '';

    $formatted_start_date = (
        !empty($policy_start_date) && $policy_start_date != '0000-00-00'
    ) ? date('d-m-Y', strtotime($policy_start_date)) : '-';

    $formatted_end_date = (
        !empty($policy_end_date) && $policy_end_date != '0000-00-00'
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

    $total_deduction = (float)($row['emp_contribution'] ?? 0);

    /* Actual Deduction from staff_deduction */
    $individual_deduction = (float)($deductions[$id] ?? 0);

    /* Remaining Balance */
    $repayment_balance = max(
        0,
        $total_deduction - $individual_deduction
    );

    $sub_array[] = moneyFormatIndia($repayment_balance);

    /* Staff Profile Button */
    $staff_profile_button = "
        <button type='button'
            class='btn btn-sm btn-info staff_profile_view'
            data-staff-id='{$row['staff_id']}'>
            View
        </button>
    ";

    $sub_array[] = $staff_profile_button;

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

    /* =================================================
       ACTION BUTTONS
    ================================================= */

    $edit_button = "
        <span class='icon-border_color individualInsuranceEditBtn'
            value='{$id}'></span>
    ";

    /* Delete Allowed if Expired or Within First Month */
    $allow_delete = false;

    $today_date = new DateTime($today);

    /* Allow Delete if Policy Expired */
    if (
        !empty($policy_end_date) &&
        $policy_end_date != '0000-00-00' &&
        $policy_end_date < $today
    ) {
        $allow_delete = true;
    } elseif (
        !empty($policy_start_date) &&
        $policy_start_date != '0000-00-00'
    ) {
        try {
            $start_date = new DateTime($policy_start_date);
            $delete_limit_date = clone $start_date;
            $delete_limit_date->modify('+1 month');

            if ($today_date < $delete_limit_date) {
                $allow_delete = true;
            }
        } catch (Exception $e) {
            $allow_delete = false;
        }
    }

    /* Delete Button */
    if ($allow_delete) {
        $delete_button = "
            <span class='icon-delete individualInsuranceDeleteBtn'
                value='{$id}'></span>
        ";
    } else {
        $delete_button = "
            <span class='icon-delete text-muted'
                style='opacity:0.4;cursor:not-allowed;'
                title='Delete is not allowed during the active policy period'></span>
        ";
    }

    $sub_array[] = $edit_button . ' ' . $delete_button;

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
