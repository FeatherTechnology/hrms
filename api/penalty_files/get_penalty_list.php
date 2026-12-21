
<?php

include '../../ajaxconfig.php';
session_start();

$userid = $_SESSION['user_id'] ?? '';

/* ---------- Logged In User Details ---------- */

$userStmt = $pdo->prepare("SELECT  u.staff_name_id, u.user_type,  u.director_name,  u.director_company,  sc.company_id FROM users u  LEFT JOIN staff_creation sc
        ON sc.id = u.staff_name_id WHERE u.id = ? ");

$userStmt->execute([$userid]);
$userData = $userStmt->fetch(PDO::FETCH_ASSOC);

$user_type        = $userData['user_type'] ?? 0;
$my_staff_id      = $userData['staff_name_id'] ?? 0;
$company_id       = $userData['company_id'] ?? 0;
$director_company = $userData['director_company'] ?? '';
$director_id      = $userData['director_name'] ?? 0;

/* ---------- Column Map for Ordering ---------- */
$columns = [
    'sp.id',
    'cc.company_name',
    'bc.branch_name',
    'dep.department_name',
    'tc.team_name',
    'dc.designation',
    'sc.staff_name',
    'sp.penalty_type',
    'sp.penalty_amount',
    'sp.ded_frm_salary',
    'sp.ded_start_month',
    'sp.id'
];


/* ---------- Base Query ---------- */

$baseQuery = "
    FROM staff_penalty sp

    LEFT JOIN staff_creation sc
        ON sc.id = sp.staff_id

    LEFT JOIN company_creation cc
        ON cc.id = sp.company_id

    LEFT JOIN occupation_info oi
        ON oi.id = (
            SELECT MAX(oi2.id)
            FROM occupation_info oi2
            WHERE oi2.staff_profile_id = sp.staff_id
              AND oi2.effective_from <= CURDATE()
        )

    LEFT JOIN branch_creation bc
        ON bc.id = oi.branch_id

    LEFT JOIN department_creation dep
        ON dep.id = oi.department

    LEFT JOIN team_name_creation tc
        ON tc.id = oi.team

    LEFT JOIN designation_creation dc
        ON dc.id = oi.designation

    WHERE sp.status = 0

";

$params = [];


/* ---------- Reporting Person Access ---------- */

if ($user_type == 2) {

    // Staff: Direct reporting person mapping

    $baseQuery .= "

        AND sp.staff_id IN (
            SELECT rpm.reporting_staff
            FROM reporting_person rp
            INNER JOIN reporting_person_mapping rpm
                ON rpm.reporting_person_id = rp.id
            WHERE rp.user_type = 2
              AND rp.reporting_person = :my_staff_id
        )
    ";
    $params[':my_staff_id'] = $my_staff_id;

} elseif ($user_type == 1) {

    // Director: Complete reporting hierarchy

    $baseQuery .= "

        AND sp.staff_id IN (
            WITH RECURSIVE staff_hierarchy AS (
                SELECT rpm.reporting_staff AS staff_id

                FROM reporting_person rp

                INNER JOIN reporting_person_mapping rpm
                    ON rpm.reporting_person_id = rp.id

                WHERE rp.user_type = 1
                  AND rp.director_id = :director_id

                UNION ALL

                SELECT rpm2.reporting_staff AS staff_id

                FROM staff_hierarchy sh

                INNER JOIN reporting_person rp2
                    ON rp2.user_type = 2
                   AND rp2.reporting_person = sh.staff_id

                INNER JOIN reporting_person_mapping rpm2
                    ON rpm2.reporting_person_id = rp2.id

            )

            SELECT staff_id
            FROM staff_hierarchy

        )

    ";

    $params[':director_id'] = $director_id;


} else {

    // Invalid user type
    $baseQuery .= " AND 1 = 0 ";

}

/* ---------- Company Access ---------- */
if ($user_type == 1) {

    // Director: Multiple companies

    $companyIds = array_filter(
        array_map('intval', explode(',', $director_company))
    );

    if (!empty($companyIds)) {

        $placeholders = [];

        foreach ($companyIds as $k => $id) {

            $key = ":cmp$k";

            $placeholders[] = $key;

            $params[$key] = $id;

        }

        $baseQuery .= "
            AND sp.company_id IN (
                " . implode(',', $placeholders) . "
            )
        ";

    } else {

        $baseQuery .= " AND 1 = 0 ";

    }


} elseif ($user_type == 2) {

    // Staff: Own company

    $baseQuery .= "
        AND sp.company_id = :company_id
    ";

    $params[':company_id'] = $company_id;

}


/* ---------- Search ---------- */

$searchQuery = $baseQuery;

$searchParams = $params;

if (!empty($_POST['search']['value'])) {

    $searchText = trim($_POST['search']['value']);

    $search = '%' . $searchText . '%';

    $searchQuery .= "

        AND (

            sc.staff_id LIKE :search1

            OR sc.staff_name LIKE :search2

            OR cc.company_name LIKE :search3

            OR bc.branch_name LIKE :search4

            OR dep.department_name LIKE :search5

            OR tc.team_name LIKE :search6

            OR dc.designation LIKE :search7

            OR sp.penalty_type LIKE :search8

            OR CAST(sp.penalty_amount AS CHAR) LIKE :search9

            OR CAST(sp.ded_frm_salary AS CHAR) LIKE :search10

        )

    ";

    for ($i = 1; $i <= 10; $i++) {

        $searchParams[":search$i"] = $search;

    }

}


/* ---------- ORDER ---------- */

$orderBy = '';

if (isset($_POST['order'][0]['column'])) {

    $colIndex = (int) $_POST['order'][0]['column'];

    $dir = (
        isset($_POST['order'][0]['dir']) &&
        $_POST['order'][0]['dir'] === 'desc'
    ) ? 'DESC' : 'ASC';

    if (isset($columns[$colIndex])) {

        $orderBy = "
            ORDER BY {$columns[$colIndex]} $dir
        ";

    }

} else {

    // Latest record first

    $orderBy = " ORDER BY sp.id DESC";

}


/* ---------- LIMIT ---------- */

$start = (int) ($_POST['start'] ?? 0);

$length = (int) ($_POST['length'] ?? 10);

$limit = '';

if ($length != -1) {

    $limit = " LIMIT :start, :length ";

}


/* ---------- TOTAL COUNT ---------- */

$totalStmt = $pdo->prepare("

    SELECT COUNT(*)

    $baseQuery

");

$totalStmt->execute($params);

$recordsTotal = (int) $totalStmt->fetchColumn();


/* ---------- FILTERED COUNT ---------- */

$countStmt = $pdo->prepare("

    SELECT COUNT(*)

    $searchQuery

");

$countStmt->execute($searchParams);

$recordsFiltered = (int) $countStmt->fetchColumn();


/* ---------- DATA QUERY ---------- */

$dataQuery = "

    SELECT

        sp.*,

        sc.staff_id AS employee_code,

        sc.staff_name,

        cc.company_name,

        bc.branch_name,

        dep.department_name,

        tc.team_name,

        dc.designation

    $searchQuery

    $orderBy

    $limit

";

$dataStmt = $pdo->prepare($dataQuery);


/* ---------- Bind Params ---------- */

foreach ($searchParams as $key => $val) {

    $dataStmt->bindValue($key, $val);

}


/* ---------- Bind Pagination ---------- */

if ($length != -1) {

    $dataStmt->bindValue(
        ':start',
        $start,
        PDO::PARAM_INT
    );

    $dataStmt->bindValue(
        ':length',
        $length,
        PDO::PARAM_INT
    );

}

$dataStmt->execute();

$result = $dataStmt->fetchAll(PDO::FETCH_ASSOC);


/* ---------- Response ---------- */

$data = [];

$sno = $start + 1;

foreach ($result as $row) {


    /* ---------- Penalty Type ---------- */

    $penaltyType = htmlspecialchars(
        $row['penalty_type'] ?? '',
        ENT_QUOTES,
        'UTF-8'
    );


    /* ---------- Penalty Amount ---------- */

    $penaltyAmount = number_format(
        (float) ($row['penalty_amount'] ?? 0),
        2
    );


    /* ---------- Deduct From Salary ---------- */

    if ($row['ded_frm_salary'] == 1) {

        $deductSalary = 'Yes';

    } elseif ($row['ded_frm_salary'] == 2) {

        $deductSalary = 'No';

    } else {

        $deductSalary = '';

    }
    /* ---------- Deduction Start Month ---------- */

    if (!empty($row['ded_start_month']) && $row['ded_start_month'] != '0000-00-00') {

        $deductionStartMonth = date(
            'M Y',
            strtotime($row['ded_start_month'])
        );

    } else {

        $deductionStartMonth = '';

    }


    /* ---------- Action ---------- */

    $id = (int) $row['id'];
    $ded_start_month = $row['ded_start_month'];

    $action = "

        <span class='icon-border_color edit_penalty'
            data-id='$id'>
        </span>

        <span class='icon-delete delete_penalty'
            data-id='$id' data-ded_stat_month ='$ded_start_month'>
        </span>

    ";


    /* ---------- Data Array ---------- */

    $data[] = [

        $sno++,

        $row['company_name'] ?? '',

        $row['branch_name'] ?? '',

        $row['department_name'] ?? '',

        $row['team_name'] ?? '',

        $row['designation'] ?? '',

        $row['staff_name'] ?? '',

        $penaltyType,

        $penaltyAmount,

        $deductSalary,

        $deductionStartMonth,

        $action

    ];

}


/* ---------- OUTPUT ---------- */

echo json_encode([

    "draw" => intval($_POST['draw'] ?? 0),

    "recordsTotal" => $recordsTotal,

    "recordsFiltered" => $recordsFiltered,

    "data" => $data

]);

$pdo = null;

?>
