
<?php
require '../../ajaxconfig.php';
@session_start();

header('Content-Type: application/json');

try {
    $user_id = $_SESSION['user_id'] ?? '';
    if (empty($user_id)) {
        echo json_encode([]);
        exit;
    }

    $getUser = $pdo->prepare("
        SELECT
            user_type,
            director_company,
            company_id,
            mapping_branch,
            mapping_department
        FROM users
        WHERE id = ?
    ");

    $getUser->execute([$user_id]);

    $userInfo = $getUser->fetch(PDO::FETCH_ASSOC);

    if (!$userInfo) {
        echo json_encode([]);
        exit;
    }

    $user_type = (int)$userInfo['user_type'];

    if ($user_type == 1) {
        $company_mapping = $userInfo['director_company'] ?? '';
    } elseif ($user_type == 2) {
        $company_mapping = $userInfo['company_id'] ?? '';
    } else {
        echo json_encode([]);
        exit;
    }

    $company_ids = array_values(array_unique(array_filter(
        array_map(
            'intval',
            explode(',', (string)$company_mapping)
        ),
        fn($id) => $id > 0
    )));

    if (empty($company_ids)) {
        echo json_encode([]);
        exit;
    }

    $mapping_branch = trim(
        (string)($userInfo['mapping_branch'] ?? '')
    );

    $mapping_department = trim(
        (string)($userInfo['mapping_department'] ?? '')
    );

    $where = [];
    $params = [];

    $company_placeholders = implode(
        ',',
        array_fill(0, count($company_ids), '?')
    );

    $where[] = "sgc.company_id IN ($company_placeholders)";

    foreach ($company_ids as $id) {
        $params[] = $id;
    }

    if ($user_type == 2 && $mapping_branch !== '') {

        $branch_ids = array_values(array_unique(array_filter(
            array_map(
                'intval',
                explode(',', $mapping_branch)
            ),
            fn($id) => $id > 0
        )));

        if (empty($branch_ids)) {
            echo json_encode([]);
            exit;
        }

        $branch_conditions = [];

        foreach ($branch_ids as $id) {

            $branch_conditions[] =
                "FIND_IN_SET(?, REPLACE(sgc.branch_id, ' ', ''))";

            $params[] = $id;
        }

        $where[] = "(" . implode(" OR ", $branch_conditions) . ")";
    }

    if ($user_type == 2 && $mapping_department !== '') {

        $department_ids = array_values(array_unique(array_filter(
            array_map(
                'intval',
                explode(',', $mapping_department)
            ),
            fn($id) => $id > 0
        )));

        if (empty($department_ids)) {
            echo json_encode([]);
            exit;
        }

        $department_conditions = [];

        foreach ($department_ids as $id) {

            $department_conditions[] =
                "FIND_IN_SET(?, REPLACE(sgc.department_id, ' ', ''))";

            $params[] = $id;
        }

        $where[] = "(" . implode(" OR ", $department_conditions) . ")";
    }

    $where[] = "sgc.status = 0";
   
    $whereSQL = "WHERE " . implode(" AND ", $where);

    $sql = "
        SELECT
            sgc.id,
            sgc.company_id,
            sgc.branch_id,
            sgc.department_id,
            sgc.gift_month,

            cc.company_name,

            GROUP_CONCAT(
                DISTINCT bc.branch_name
                ORDER BY bc.branch_name
                SEPARATOR ', '
            ) AS branch_names,

            GROUP_CONCAT(
                DISTINCT dc.department_name
                ORDER BY dc.department_name
                SEPARATOR ', '
            ) AS department_names

        FROM staff_gift_creation sgc

        LEFT JOIN company_creation cc
            ON cc.id = sgc.company_id

        LEFT JOIN branch_creation bc
            ON FIND_IN_SET(
                bc.id,
                REPLACE(sgc.branch_id, ' ', '')
            )

        LEFT JOIN department_creation dc
            ON FIND_IN_SET(
                dc.id,
                REPLACE(sgc.department_id, ' ', '')
            )

        $whereSQL 

        GROUP BY sgc.id

        ORDER BY sgc.id DESC
    ";

    $qry = $pdo->prepare($sql);
    $qry->execute($params);


    $com_gft_list_arr = [];

    $i = 0;

    while ($row = $qry->fetch(PDO::FETCH_ASSOC)) {

        $id = (int)$row['id'];

        $com_gft_list_arr[$i]['sno'] = $i + 1;

        $com_gft_list_arr[$i]['company_name'] =
            htmlspecialchars(
                $row['company_name'] ?? '',
                ENT_QUOTES,
                'UTF-8'
            );

        $com_gft_list_arr[$i]['branch'] =
            htmlspecialchars(
                $row['branch_names'] ?? '',
                ENT_QUOTES,
                'UTF-8'
            );

        $com_gft_list_arr[$i]['department'] =
            htmlspecialchars(
                $row['department_names'] ?? '',
                ENT_QUOTES,
                'UTF-8'
            );

        $com_gft_list_arr[$i]['gift_month'] =
            !empty($row['gift_month'])
                ? date('M Y', strtotime($row['gift_month']))
                : '';

       // ======================================
// ACTION BUTTONS
// ======================================

$action_buttons = '
    <button
        class="btn btn-primary view_btn"
        data-id="' . (int)$row['id'] . '"
        data-company_id="' . (int)$row['company_id'] . '"
        data-branch_ids="' . htmlspecialchars($row['branch_id'] ?? '', ENT_QUOTES, 'UTF-8') . '"
        data-department_ids="' . htmlspecialchars($row['department_id'] ?? '', ENT_QUOTES, 'UTF-8') . '"
        data-gift_month="' . htmlspecialchars($row['gift_month'] ?? '', ENT_QUOTES, 'UTF-8') . '"
    >
        View
    </button>

    &nbsp;&nbsp;&nbsp;

    <button
        class="btn btn-primary delete_btn"
        data-id="' . $id . '"
    >
        Remove
    </button>
';

$com_gft_list_arr[$i]['action'] = $action_buttons;

        $i++;
    }

    echo json_encode($com_gft_list_arr);

} catch (Throwable $e) {

    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);

}

$pdo = null;
?>
