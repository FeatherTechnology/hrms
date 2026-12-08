
<?php
require "../../ajaxconfig.php";
@session_start();
$today = date('Y-m-d');

/* DataTable Columns */
$column = [
    'gi.id',
    'cc.company_name',
    'gi.insurance_company',
    'gi.insurance_name',
    'gi.insurance_type',
    'gi.policy_number',
    'gi.pol_start_date',
    'gi.pol_end_date',
    'gi.id',
    'gi.id',
];

/* Main Query */
$query = "SELECT
            gi.*,
            cc.company_name
          FROM group_insurance gi
          LEFT JOIN company_creation cc
            ON gi.company_id = cc.id
          WHERE gi.status = 0 ";

$params = [];

/* Search */
$search = '';

if (isset($_POST['search'])) {
    if (is_array($_POST['search'])) {
        $search = trim($_POST['search']['value'] ?? '');
    } else {
        $search = trim($_POST['search']);
    }
}

if ($search !== '') {
    $query .= " AND (
        cc.company_name LIKE :search
        OR gi.insurance_name LIKE :search
        OR gi.insurance_type LIKE :search
        OR gi.policy_number LIKE :search
        OR gi.pol_start_date LIKE :search
        OR gi.pol_end_date LIKE :search
    )";

    $params[':search'] = '%' . $search . '%';
}

/* Total Count */
$totalQuery = "SELECT COUNT(*) FROM group_insurance";
$recordsTotal = $pdo->query($totalQuery)->fetchColumn();

/* Filtered Count */
$countQuery = "SELECT COUNT(*)
               FROM group_insurance gi
               LEFT JOIN company_creation cc
                   ON gi.company_id = cc.id
               WHERE 1=1";

if ($search !== '') {
    $countQuery .= " AND (
        cc.company_name LIKE :search
        OR gi.insurance_company LIKE :search
        OR gi.insurance_name LIKE :search
        OR gi.insurance_type LIKE :search
        OR gi.policy_number LIKE :search
        OR gi.pol_start_date LIKE :search
        OR gi.pol_end_date LIKE :search
    )";
}

$countStmt = $pdo->prepare($countQuery);
$countStmt->execute($params);
$recordsFiltered = $countStmt->fetchColumn();

/* Ordering */
if (isset($_POST['order'])) {

    $order_column = intval($_POST['order'][0]['column']);
    $order_dir = strtoupper($_POST['order'][0]['dir'] ?? 'DESC');

    if (isset($column[$order_column])) {
        $query .= " ORDER BY " . $column[$order_column] .
            ($order_dir === 'ASC' ? ' ASC' : ' DESC');
    } else {
        $query .= " ORDER BY gi.id DESC";
    }
} else {
    $query .= " ORDER BY gi.id DESC";
}

/* Pagination */
$query1 = '';

if (isset($_POST['length']) && $_POST['length'] != -1) {
    $start = max(0, intval($_POST['start'] ?? 0));
    $length = max(0, intval($_POST['length']));
    $query1 = " LIMIT $start, $length";
}

/* Execute Query */
$statement = $pdo->prepare($query);
$statement->execute($params);

$result = $statement->fetchAll(PDO::FETCH_ASSOC);

/* Prepare Data */
$data = [];
$sno = intval($_POST['start'] ?? 0) + 1;

foreach ($result as $row) {

    $sub_array = [];

    $sub_array[] = $sno++;
    $sub_array[] = $row['company_name'] ?? '';
    $sub_array[] = $row['insurance_company'] ?? '';
    $sub_array[] = $row['insurance_name'] ?? '';
    $sub_array[] = $row['insurance_type'] ?? '';
    $sub_array[] = $row['policy_number'] ?? '';

    $sub_array[] = !empty($row['pol_start_date'])
        ? date('d-m-Y', strtotime($row['pol_start_date']))
        : '';

    $sub_array[] = !empty($row['pol_end_date'])
        ? date('d-m-Y', strtotime($row['pol_end_date']))
        : '';

    /* Policy Status */
    $policy_status = (
        !empty($row['pol_end_date']) &&
        $row['pol_end_date'] < $today
    ) ? 'Expired' : 'Active';

    $sub_array[] = $policy_status;

    /* Action */
    $policy_start_date = $row['pol_start_date'];
    $policy_end_date = $row['pol_end_date'];

    $start_date = new DateTime($policy_start_date);
    $first_month_end = (clone $start_date)->modify('+1 month');
    $today_date = new DateTime($today);

    $is_expired = !empty($policy_end_date) && $policy_end_date < $today;
    $is_first_month = $today_date < $first_month_end;

    $action_buttons = "<span class='icon-border_color groupInsuranceEditBtn' value='" . $row['id'] . "'></span>&nbsp;&nbsp;&nbsp;";

     

    $sub_array[] = $action_buttons;

    $data[] = $sub_array;
}

/* Output */
$output = [
    "draw" => intval($_POST['draw'] ?? 0),
    "recordsTotal" => intval($recordsTotal),
    "recordsFiltered" => intval($recordsFiltered),
    "data" => $data
];

echo json_encode($output);
?>
