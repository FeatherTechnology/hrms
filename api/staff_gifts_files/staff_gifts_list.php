
<?php
require "../../ajaxconfig.php";
@session_start();

$user_id = $_SESSION['user_id'] ?? '';

/* ==========================================
   GET FILTER PARAMETERS
========================================== */

$params = $_POST['params'] ?? [];

$company_id = $params['company_id'] ?? $_POST['company_id'] ?? '';

$gift_month = $params['gift_month'] ?? $_POST['gift_month'] ?? '';

$branch_id = $params['branch_id'] ?? $_POST['branch_id'] ?? [];

$department_id = $params['department_id'] ?? $_POST['department_id'] ?? [];

// View Mode Parameters
$gift_id = $params['gift_id'] ?? $_POST['gift_id'] ?? '';

$view_only = filter_var(
    $params['view_only'] ?? $_POST['view_only'] ?? false,
    FILTER_VALIDATE_BOOLEAN
);


/* ==========================================
   NORMALIZE FILTER ARRAYS
========================================== */

if (!is_array($branch_id)) {
    $branch_id = ($branch_id !== '') ? explode(',', $branch_id) : [];
}

if (!is_array($department_id)) {
    $department_id = ($department_id !== '') ? explode(',', $department_id) : [];
}

$branch_id = array_values(array_filter($branch_id, function ($v) {
    return $v !== '' && $v !== null;
}));

$department_id = array_values(array_filter($department_id, function ($v) {
    return $v !== '' && $v !== null;
}));


/* ==========================================
   SEARCH AND PAGINATION
========================================== */

$search = $_POST['search']['value']
    ?? $_POST['search']
    ?? '';

if (is_array($search)) {
    $search = $search['value'] ?? '';
}

$start  = max(0, intval($_POST['start'] ?? 0));

$length = intval($_POST['length'] ?? 10);

$draw   = intval($_POST['draw'] ?? 0);


/* ==========================================
   EFFECTIVE DATE
========================================== */

$effective_month = '';

if (!empty($gift_month)) {

    $effective_month = $gift_month . '-01';

    $end_date = $effective_month;

} else {

    $end_date = date('Y-m-d');

}


/* ==========================================
   VALIDATE VIEW MODE
========================================== */

if ($view_only && (empty($gift_id) || !ctype_digit((string)$gift_id))) {

    echo json_encode([
        "draw" => $draw,
        "recordsTotal" => 0,
        "recordsFiltered" => 0,
        "data" => []
    ]);

    exit;
}


/* ==========================================
   DATATABLE ORDER COLUMNS
========================================== */

$column = [
    'sc.id',
    'cc.company_name',
    'bc.branch_name',
    'd.department_name',
    'ti.team_name',
    'des.designation',
    'sc.staff_name',
    'sc.joining_date',
    'sc.id',
    'sc.id',
    'sc.id'
];


/* ==========================================
   GIFT JOIN CONDITION
========================================== */

$giftJoinCondition = "";
$giftJoinParams = [];

if (!empty($gift_id) && ctype_digit((string)$gift_id)) {

    // Gift ID received: Show saved gift details
    $giftJoinCondition = "
        AND sg.staff_gift_creation_id = ?
    ";

    $giftJoinParams[] = $gift_id;

} else {

    // Gift ID not received: Do not show saved gift details
    $giftJoinCondition = "
        AND 1 = 0
    ";

}

/* ==========================================
   BASE QUERY
========================================== */

$baseQuery = "

    FROM staff_creation sc

    LEFT JOIN company_creation cc
        ON sc.company_id = cc.id

    INNER JOIN (
        SELECT oi1.*
        FROM occupation_info oi1
        WHERE oi1.id = (
            SELECT MAX(oi2.id)
            FROM occupation_info oi2
            WHERE oi2.staff_profile_id = oi1.staff_profile_id
              AND oi2.effective_from <= ?
        )
    ) oc
        ON oc.staff_profile_id = sc.id

    LEFT JOIN staff_gifts sg
        ON sg.staff_profile_id = sc.id
        AND sg.gift_month = ?
        $giftJoinCondition

    LEFT JOIN branch_creation bc
        ON oc.branch_id = bc.id

    LEFT JOIN department_creation d
        ON oc.department = d.id

    LEFT JOIN team_name_creation ti
        ON oc.team = ti.id

    LEFT JOIN designation_creation des
        ON oc.designation = des.id

    WHERE 1=1

";


/* ==========================================
   BASE PARAMETERS
========================================== */

$baseParams = [
    $end_date,
    $effective_month
];

$baseParams = array_merge(
    $baseParams,
    $giftJoinParams
);

$where = "";


/* ==========================================
   COMPANY FILTER
========================================== */

if ($company_id !== '' && $company_id !== null) {

    $where .= " AND sc.company_id = ?";

    $baseParams[] = $company_id;
}


/* ==========================================
   BRANCH FILTER
========================================== */

if (!empty($branch_id)) {

    $placeholders = implode(
        ',',
        array_fill(0, count($branch_id), '?')
    );

    $where .= " AND oc.branch_id IN ($placeholders)";

    $baseParams = array_merge(
        $baseParams,
        $branch_id
    );
}


/* ==========================================
   DEPARTMENT FILTER
========================================== */

if (!empty($department_id)) {

    $placeholders = implode(
        ',',
        array_fill(0, count($department_id), '?')
    );

    $where .= " AND oc.department IN ($placeholders)";

    $baseParams = array_merge(
        $baseParams,
        $department_id
    );
}


/* ==========================================
   SEARCH FILTER
========================================== */

$searchWhere = "";

$searchParams = [];

if ($search !== '') {

    $searchWhere = "
        AND (
            sc.staff_id LIKE ?
            OR sc.staff_name LIKE ?
            OR cc.company_name LIKE ?
            OR bc.branch_name LIKE ?
            OR d.department_name LIKE ?
            OR ti.team_name LIKE ?
            OR des.designation LIKE ?
        )
    ";

    $searchValue = '%' . $search . '%';

    $searchParams = array_fill(0, 7, $searchValue);
}


/* ==========================================
   TOTAL RECORD COUNT
========================================== */

$totalQuery = "

    SELECT COUNT(DISTINCT sc.id)

    $baseQuery

";

$totalStmt = $pdo->prepare($totalQuery);

$totalStmt->execute(
    array_merge(
        [
            $end_date,
            $effective_month
        ],
        $giftJoinParams
    )
);

$recordsTotal = $totalStmt->fetchColumn();


/* ==========================================
   FILTERED RECORD COUNT
========================================== */

$countQuery = "

    SELECT COUNT(DISTINCT sc.id)

    $baseQuery

    $where

    $searchWhere

";

$countParams = array_merge(
    $baseParams,
    $searchParams
);

$countStmt = $pdo->prepare($countQuery);

$countStmt->execute($countParams);

$recordsFiltered = $countStmt->fetchColumn();


/* ==========================================
   ORDERING
========================================== */

$orderBy = " ORDER BY sc.id DESC";

if (isset($_POST['order'][0]['column'])) {

    $order_column = intval(
        $_POST['order'][0]['column']
    );

    $order_dir = strtoupper(
        $_POST['order'][0]['dir'] ?? 'DESC'
    );

    if (isset($column[$order_column])) {

        $orderBy = " ORDER BY "
            . $column[$order_column]
            . ($order_dir === 'ASC' ? ' ASC' : ' DESC');

    }
}


/* ==========================================
   MAIN SELECT QUERY
========================================== */

$query = "

    SELECT

        sc.id,
        sc.staff_id,
        sc.staff_name,
        sc.joining_date,

        cc.company_name,
        bc.branch_name,
        d.department_name,
        ti.team_name,
        des.designation,

        sg.id AS gift_id,
        sg.gift_items,
        sg.gift_value

    $baseQuery

    $where

    $searchWhere

    $orderBy

";


/* ==========================================
   PAGINATION
========================================== */

if ($length != -1) {

    $query .= " LIMIT $start, $length";

}


/* ==========================================
   EXECUTE MAIN QUERY
========================================== */

$statement = $pdo->prepare($query);

$mainParams = array_merge(
    $baseParams,
    $searchParams
);

$statement->execute($mainParams);

$result = $statement->fetchAll(PDO::FETCH_ASSOC);


/* ==========================================
   PREPARE DATATABLE DATA
========================================== */

$data = [];

$sno = $start + 1;

foreach ($result as $row) {

    $sub_array = [];

    $staff_profile_id = (int)$row['id'];


    /* ======================================
       JOINING DATE
    ====================================== */

    $joining_date = '-';

    if (!empty($row['joining_date'])) {

        $joining_date = date(
            'd-m-Y',
            strtotime($row['joining_date'])
        );

    }


    /* ======================================
       TRAVEL CALCULATION
    ====================================== */

    $travel = '-';

    if (!empty($row['joining_date'])) {

        $joinDate = new DateTime(
            date('Y-m-d', strtotime($row['joining_date']))
        );

        $giftDate = new DateTime($end_date);

        if ($joinDate <= $giftDate) {

            $difference = $joinDate->diff($giftDate);

            $travel = $difference->y . " Years "
                    . $difference->m . " Months "
                    . $difference->d . " Days";

        } else {

            $travel = "0 Years 0 Months 0 Days";

        }

    }


    /* ======================================
       S.NO
    ====================================== */

    $sub_array[] = $sno++;


    /* ======================================
       COMPANY
    ====================================== */

    $sub_array[] = htmlspecialchars(
        $row['company_name'] ?? '-',
        ENT_QUOTES,
        'UTF-8'
    );


    /* ======================================
       BRANCH
    ====================================== */

    $sub_array[] = htmlspecialchars(
        $row['branch_name'] ?? '-',
        ENT_QUOTES,
        'UTF-8'
    );


    /* ======================================
       DEPARTMENT
    ====================================== */

    $sub_array[] = htmlspecialchars(
        $row['department_name'] ?? '-',
        ENT_QUOTES,
        'UTF-8'
    );


    /* ======================================
       TEAM
    ====================================== */

    $sub_array[] = htmlspecialchars(
        $row['team_name'] ?? '-',
        ENT_QUOTES,
        'UTF-8'
    );


    /* ======================================
       DESIGNATION
    ====================================== */

    $sub_array[] = htmlspecialchars(
        $row['designation'] ?? '-',
        ENT_QUOTES,
        'UTF-8'
    );


    /* ======================================
       STAFF NAME
    ====================================== */

    $sub_array[] = htmlspecialchars(
        $row['staff_name'] ?? '-',
        ENT_QUOTES,
        'UTF-8'
    );


    /* ======================================
       JOINING DATE
    ====================================== */

    $sub_array[] = $joining_date;


    /* ======================================
       TRAVEL
    ====================================== */

    $sub_array[] = $travel;


    /* ======================================
       GIFT ITEMS INPUT
    ====================================== */

    $gift_items = htmlspecialchars(
        $row['gift_items'] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );

    $gift_value = htmlspecialchars(
        $row['gift_value'] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );

    // Readonly only in View Mode
    $readonly = $view_only ? 'readonly' : '';

    $sub_array[] = '
        <input
            type="text"
            class="form-control gift_items"
            name="gift_items[' . $staff_profile_id . ']"
            data-staff-id="' . $staff_profile_id . '"
            value="' . $gift_items . '"
            placeholder="Enter Gift Items"
            ' . $readonly . '
        >
    ';


    /* ======================================
       GIFT VALUE INPUT
    ====================================== */

    $sub_array[] = '
        <input
            type="number"
            class="form-control gift_value"
            name="gift_value[' . $staff_profile_id . ']"
            data-staff-id="' . $staff_profile_id . '"
            value="' . $gift_value . '"
            placeholder="Enter Gift Value"
            min="0"
            step="0.01"
            ' . $readonly . '
        >
    ';


    $data[] = $sub_array;

}


/* ==========================================
   OUTPUT JSON
========================================== */

$output = [

    "draw" => $draw,

    "recordsTotal" => (int)$recordsTotal,

    "recordsFiltered" => (int)$recordsFiltered,

    "data" => $data

];

header('Content-Type: application/json');

echo json_encode($output);

?>
