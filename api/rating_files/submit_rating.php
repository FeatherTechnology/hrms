
<?php

require '../../ajaxconfig.php';

@session_start();

$rating_titles_id = $_POST['rating_titles_id'] ?? '';
$rating_company_name = $_POST['rating_company_name'] ?? '';

$rating_branch_name = $_POST['rating_branch_name'] ?? [];
$rating_branch_name2 = $_POST['rating_branch_name2'] ?? [];

$rating_branch_name = is_array($rating_branch_name)
    ? $rating_branch_name
    : explode(',', $rating_branch_name);

$rating_branch_name2 = is_array($rating_branch_name2)
    ? $rating_branch_name2
    : explode(',', $rating_branch_name2);

$rating_department_name = $_POST['rating_department_name'] ?? [];
$rating_department_name2 = $_POST['rating_department_name2'] ?? [];

$rating_department_name = is_array($rating_department_name)
    ? $rating_department_name
    : explode(',', $rating_department_name);

$rating_department_name2 = is_array($rating_department_name2)
    ? $rating_department_name2
    : explode(',', $rating_department_name2);

$rating_start_date = $_POST['rating_start_date'] ?? '';
$rating_end_date = $_POST['rating_end_date'] ?? '';
$rating_title = $_POST['rating_title'] ?? '';
$rating_description = $_POST['rating_description'] ?? '';

$user_id = $_SESSION['user_id'] ?? '';

$result = 0;

if ($rating_titles_id != '') {

    $stmt = $pdo->prepare("
        UPDATE rating_titles SET
            company_id = ?,
            start_date_time = ?,
            end_date_time = ?,
            rating_title = ?,
            rating_description = ?,
            update_login_id = ?,
            updated_date = NOW()
        WHERE id = ?
    ");

    $stmt->execute([
        $rating_company_name,
        $rating_start_date,
        $rating_end_date,
        $rating_title,
        $rating_description,
        $user_id,
        $rating_titles_id
    ]);

    // ---------------------------------
    // DEPARTMENT MAPPING UPDATE
    // ---------------------------------

    // Remove empty and zero department IDs
    $rating_department_name = array_values(array_unique(array_filter(
        array_map('intval', $rating_department_name),
        function ($id) {
            return $id > 0;
        }
    )));

    $rating_department_name2 = array_values(array_unique(array_filter(
        array_map('intval', $rating_department_name2),
        function ($id) {
            return $id > 0;
        }
    )));

    // Calculate deleted and newly added IDs
    $rating_to_delete = array_diff(
        $rating_department_name2,
        $rating_department_name
    );

    $rating_to_insert = array_diff(
        $rating_department_name,
        $rating_department_name2
    );

    // Delete unselected departments
    foreach ($rating_to_delete as $department_del_id) {

        $stmt = $pdo->prepare("
            DELETE FROM rating_department_mapping
            WHERE rating_titles_id = ?
            AND department_id = ?
        ");

        $stmt->execute([
            $rating_titles_id,
            $department_del_id
        ]);
    }

    // Insert new departments
    foreach ($rating_to_insert as $department_new_id) {

        if ($department_new_id > 0) {

            $stmt = $pdo->prepare("
                INSERT INTO rating_department_mapping
                (rating_titles_id, department_id)
                VALUES (?, ?)
            ");

            $stmt->execute([
                $rating_titles_id,
                $department_new_id
            ]);
        }
    }


    // ---------------------------------
    // BRANCH MAPPING UPDATE
    // ---------------------------------

    // Remove empty and zero branch IDs
    $rating_branch_name = array_values(array_unique(array_filter(
        array_map('intval', $rating_branch_name),
        function ($id) {
            return $id > 0;
        }
    )));

    $rating_branch_name2 = array_values(array_unique(array_filter(
        array_map('intval', $rating_branch_name2),
        function ($id) {
            return $id > 0;
        }
    )));

    // Calculate deleted and newly added IDs
    $branch_to_delete = array_diff(
        $rating_branch_name2,
        $rating_branch_name
    );

    $branch_to_insert = array_diff(
        $rating_branch_name,
        $rating_branch_name2
    );

    // Delete unselected branches
    foreach ($branch_to_delete as $branch_del_id) {

        $stmt = $pdo->prepare("
            DELETE FROM rating_branch_mapping
            WHERE rating_titles_id = ?
            AND branch_id = ?
        ");

        $stmt->execute([
            $rating_titles_id,
            $branch_del_id
        ]);
    }

    // Insert new branches
    foreach ($branch_to_insert as $branch_new_id) {

        if ($branch_new_id > 0) {

            $stmt = $pdo->prepare("
                INSERT INTO rating_branch_mapping
                (rating_titles_id, branch_id)
                VALUES (?, ?)
            ");

            $stmt->execute([
                $rating_titles_id,
                $branch_new_id
            ]);
        }
    }

    $result = 1; // Update successful

} else {

    // ---------------------------------
    // INSERT RATING TITLE
    // ---------------------------------

    $stmt = $pdo->prepare("
        INSERT INTO rating_titles
        (
            company_id,
            start_date_time,
            end_date_time,
            rating_title,
            rating_description,
            rating_status,
            insert_login_id,
            created_date
        )
        VALUES (?, ?, ?, ?, ?, '0', ?, NOW())
    ");

    $stmt->execute([
        $rating_company_name,
        $rating_start_date,
        $rating_end_date,
        $rating_title,
        $rating_description,
        $user_id
    ]);

    $rating_titles_id = $pdo->lastInsertId();


    // ---------------------------------
    // INSERT DEPARTMENT MAPPING
    // ---------------------------------

    foreach ($rating_department_name as $department_id) {

        $department_id = (int)trim($department_id);

        if ($department_id > 0) {

            $stmt = $pdo->prepare("
                INSERT INTO rating_department_mapping
                (rating_titles_id, department_id)
                VALUES (?, ?)
            ");

            $stmt->execute([
                $rating_titles_id,
                $department_id
            ]);
        }
    }


    // ---------------------------------
    // INSERT BRANCH MAPPING
    // ---------------------------------

    foreach ($rating_branch_name as $branch_id) {

        $branch_id = (int)trim($branch_id);

        if ($branch_id > 0) {

            $stmt = $pdo->prepare("
                INSERT INTO rating_branch_mapping
                (rating_titles_id, branch_id)
                VALUES (?, ?)
            ");

            $stmt->execute([
                $rating_titles_id,
                $branch_id
            ]);
        }
    }

    $result = 2; // Insert successful
}

echo json_encode($result);

?>
