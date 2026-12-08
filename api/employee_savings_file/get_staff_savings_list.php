<?php
require "../../ajaxconfig.php";
@session_start();

$user_id = $_SESSION['user_id'] ?? '';

/* Get Filters */
$company_id    = $_POST['params']['company_id'] ?? '';
$branch_id    = $_POST['params']['branch_id'] ?? '';
$department_id = $_POST['params']['department_id'] ?? '';
$search       = $_POST['search'] ?? '';

$start  = max(0, intval($_POST['start'] ?? 0));
$length = intval($_POST['length'] ?? 10);
$draw   = intval($_POST['draw'] ?? 0);

/* DataTable Columns */
$column = [
    'sc.id',
    'cc.company_name',
    'bc.branch_name',
    'd.department_name',
    'ti.team_name',
    'des.designation',
    'sc.staff_name',
    'ss.start_date',
    'ss.monthly_deduction',
    'ss.principal',
    'ss.total_interest',
    'sc.staff_name',
    'sc.id'
];

/* Main Query */
$query = "
WITH RECURSIVE

savings_start AS (
    SELECT
        es.id AS employee_savings_id,
        es.staff_id,
        es.int_rate_per_month,
        MIN(sem.effective_month) AS start_month
    FROM employee_savings es
    INNER JOIN savings_effective_month sem
        ON sem.employee_savings_id = es.id
    GROUP BY
        es.id,
        es.staff_id,
        es.int_rate_per_month
),

month_list AS (
    SELECT
        employee_savings_id,
        staff_id,
        int_rate_per_month,
        start_month AS month_start
    FROM savings_start
    WHERE 1

    UNION ALL

    SELECT
        ml.employee_savings_id,
        ml.staff_id,
        ml.int_rate_per_month,
        DATE_ADD(ml.month_start, INTERVAL 1 MONTH)
    FROM month_list ml
    WHERE ml.month_start < DATE_FORMAT(CURDATE(), '%Y-%m-01')
),

monthly_deduction AS (
    SELECT
        ml.employee_savings_id,
        ml.staff_id,
        ml.int_rate_per_month,
        ml.month_start,

        COALESCE(
            (
                SELECT sem.savings_amount
                FROM savings_effective_month sem
                WHERE sem.employee_savings_id = ml.employee_savings_id
                  AND sem.effective_month <= ml.month_start
                ORDER BY sem.effective_month DESC, sem.id DESC
                LIMIT 1
            ), 0
        ) AS savings_amount

    FROM month_list ml
),

savings_calculation AS (

    /* First month */
    SELECT
        md.employee_savings_id,
        md.staff_id,
        md.int_rate_per_month,
        md.month_start,
        md.savings_amount,

        md.savings_amount AS principal,
        0 AS monthly_interest,
        0 AS total_interest

    FROM monthly_deduction md
    WHERE md.month_start = (
        SELECT MIN(md2.month_start)
        FROM monthly_deduction md2
        WHERE md2.employee_savings_id = md.employee_savings_id
    )

    UNION ALL

    /* Following months */
    SELECT
        md.employee_savings_id,
        md.staff_id,
        md.int_rate_per_month,
        md.month_start,
        md.savings_amount,

        sc.principal + md.savings_amount AS principal,

        sc.principal * md.int_rate_per_month / 100 AS monthly_interest,

        sc.total_interest
        + (sc.principal * md.int_rate_per_month / 100) AS total_interest

    FROM savings_calculation sc

    INNER JOIN monthly_deduction md
        ON md.employee_savings_id = sc.employee_savings_id
       AND md.month_start = DATE_ADD(sc.month_start, INTERVAL 1 MONTH)
),

savings_summary AS (
    SELECT
        es.id AS employee_savings_id,

        MIN(ss.start_month) AS start_date,

        SUM(
            CASE
                WHEN sc.month_start = DATE_FORMAT(CURDATE(), '%Y-%m-01')
                THEN sc.savings_amount
                ELSE 0
            END
        ) AS monthly_deduction,

        SUM(
            CASE
                WHEN sc.month_start = DATE_FORMAT(CURDATE(), '%Y-%m-01')
                THEN sc.principal
                ELSE 0
            END
        ) AS principal,

        SUM(
            CASE
                WHEN sc.month_start = DATE_FORMAT(CURDATE(), '%Y-%m-01')
                THEN sc.total_interest
                ELSE 0
            END
        ) AS total_interest

    FROM savings_calculation sc

    INNER JOIN savings_start ss
        ON ss.employee_savings_id = sc.employee_savings_id

    INNER JOIN employee_savings es
        ON es.id = sc.employee_savings_id

    WHERE 1

    GROUP BY
    es.id,
    es.staff_id
)

/* Staff Details */
SELECT
    sc.id,
    sc.staff_id,
    sc.staff_name,
    ss.employee_savings_id,
    cc.company_name,
    bc.branch_name,
    d.department_name,
    ti.team_name,
    des.designation,

    ss.start_date,
    ss.monthly_deduction,
    ss.principal,
    ss.total_interest

FROM staff_creation sc

LEFT JOIN company_creation cc
    ON sc.company_id = cc.id

INNER JOIN (
    SELECT *
    FROM occupation_info oi1
    WHERE oi1.id = (
        SELECT MAX(oi2.id)
        FROM occupation_info oi2
        WHERE oi2.staff_profile_id = oi1.staff_profile_id
          AND oi2.effective_from <= NOW()
    )
) oc
    ON oc.staff_profile_id = sc.id

LEFT JOIN branch_creation bc
    ON oc.branch_id = bc.id

LEFT JOIN department_creation d
    ON oc.department = d.id

LEFT JOIN team_name_creation ti
    ON oc.team = ti.id

LEFT JOIN designation_creation des
    ON oc.designation = des.id

INNER JOIN savings_summary ss
    ON ss.employee_savings_id IN (
        SELECT es.id
        FROM employee_savings es
        WHERE es.staff_id = sc.id
    )

WHERE 1=1
";

$params = [];

/* Company Filter */
if ($company_id != '') {
    $query .= " AND sc.company_id = ?";
    $params[] = $company_id;
}

/* Branch Filter */
if ($branch_id != '') {
    $query .= " AND oc.branch_id = ?";
    $params[] = $branch_id;
}

/* Department Filter */
if ($department_id != '') {
    $query .= " AND oc.department = ?";
    $params[] = $department_id;
}

/* Search */
if ($search != '') {
    $query .= " AND (
        sc.staff_id LIKE ?
        OR sc.staff_name LIKE ?
        OR cc.company_name LIKE ?
        OR bc.branch_name LIKE ?
        OR d.department_name LIKE ?
        OR ti.team_name LIKE ?
        OR des.designation LIKE ?
    )";

    $params[] = $search . '%';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
    $params[] = '%' . $search . '%';
}

/* Filtered Count */
$countQuery = "SELECT COUNT(*) FROM ($query) AS filtered";

$countStmt = $pdo->prepare($countQuery);
$countStmt->execute($params);
$number_filter_row = $countStmt->fetchColumn();

/* Ordering */
if (isset($_POST['order'][0]['column'])) {

    $order_column = intval($_POST['order'][0]['column']);
    $order_dir = strtoupper($_POST['order'][0]['dir'] ?? 'DESC');

    if (isset($column[$order_column])) {
        $query .= " ORDER BY " . $column[$order_column] .
            ($order_dir === 'ASC' ? ' ASC' : ' DESC');
    } else {
        $query .= " ORDER BY sc.id DESC";
    }

} else {
    $query .= " ORDER BY sc.id DESC";
}

/* Pagination */
if ($length != -1) {
    $query .= " LIMIT $start, $length";
}

/* Execute Query */
$statement = $pdo->prepare($query);
$statement->execute($params);
$result = $statement->fetchAll(PDO::FETCH_ASSOC);

/* Prepare Data */
$data = [];
$sno = $start + 1;

foreach ($result as $row) {

    $sub_array = [];

    $sub_array[] = $sno++;
    $sub_array[] = $row['company_name'];
    $sub_array[] = $row['branch_name'];
    $sub_array[] = $row['department_name'];
    $sub_array[] = $row['team_name'];
    $sub_array[] = $row['designation'];
    $sub_array[] = $row['staff_name'];

    $sub_array[] = !empty($row['start_date'])
        ? date('M Y', strtotime($row['start_date']))
        : '-';

    $sub_array[] = number_format((float)$row['monthly_deduction'], 2);
    $sub_array[] = number_format((float)$row['principal'], 2);
    $sub_array[] = number_format((float)$row['total_interest'], 2);

    /* Savings Chart Button */
  $sub_array[] = '<button type="button" class="btn btn-sm btn-info savings_chart" id="view_savings_chart" data-toggle="modal" data-target="#savings_chart" data-id="' . $row['employee_savings_id'] . '" data-name="' . htmlspecialchars($row['staff_name'], ENT_QUOTES) . '" data-start_date="' . date('M Y', strtotime($row['start_date'])) . '">View</button>';

                    

    /* Action Button */
    $sub_array[] = "<span class='icon-border_color edit_savings'
                        data-id='{$row['employee_savings_id']}' ></span>";

                   
                    

    $data[] = $sub_array;
}

/* Total Count */
function count_all_data($pdo)
{
    return $pdo->query("
        SELECT COUNT(DISTINCT es.id)
        FROM employee_savings es
        INNER JOIN savings_effective_month sem
            ON sem.employee_savings_id = es.id
        WHERE es.id IN (
            SELECT employee_savings_id
            FROM savings_effective_month
        )
    ")->fetchColumn();
}

/* Output */
$output = [
    "draw" => $draw,
    "recordsTotal" => count_all_data($pdo),
    "recordsFiltered" => $number_filter_row,
    "data" => $data
];

echo json_encode($output);
?>