
<?php

require '../../ajaxconfig.php';
@session_start();

try {

    $pdo->beginTransaction();

    $poll_company_name = $_POST['poll_company_name'];

    $poll_branch_name = $_POST['poll_branch_name'] ?? [];
    $poll_branch_name2 = $_POST['poll_branch_name2'] ?? [];

    $poll_branch_name = is_array($poll_branch_name)
        ? $poll_branch_name
        : explode(',', $poll_branch_name);

    $poll_branch_name2 = is_array($poll_branch_name2)
        ? $poll_branch_name2
        : explode(',', $poll_branch_name2);

    $poll_department_name = $_POST['poll_department_name'] ?? [];
    $poll_department_name2 = $_POST['poll_department_name2'] ?? [];

    $poll_department_name = is_array($poll_department_name)
        ? $poll_department_name
        : explode(',', $poll_department_name);

    $poll_department_name2 = is_array($poll_department_name2)
        ? $poll_department_name2
        : explode(',', $poll_department_name2);

    $poll_start_date = $_POST['poll_start_date'];
    $poll_end_date = $_POST['poll_end_date'];
    $poll_title = trim($_POST['poll_title']);
    $poll_description = $_POST['poll_description'];
    $selection_type = $_POST['selection_type'];
    $poll_options = isset($_POST['poll_options']) ? $_POST['poll_options'] : [];

    $user_id = $_SESSION['user_id'];
    $poll_titles_id = $_POST['poll_titles_id'];

    $result = 0;

    /*--- UPDATE poll_titles ---*/

    if ($poll_titles_id != '') {

        $stmt = $pdo->prepare("
            UPDATE poll_titles
            SET
                company_id = ?,
                start_date_time = ?,
                end_date_time = ?,
                poll_title = ?,
                poll_description = ?,
                selection_type = ?,
                update_login_id = ?,
                updated_date = NOW()
            WHERE id = ?
        ");

        $stmt->execute([
            $poll_company_name,
            $poll_start_date,
            $poll_end_date,
            $poll_title,
            $poll_description,
            $selection_type,
            $user_id,
            $poll_titles_id
        ]);


        /*---------------------------------
          DEPARTMENT UPDATE
        ---------------------------------*/

        // Remove empty and zero department IDs
        $poll_department_name = array_values(array_unique(array_filter(
            array_map('intval', $poll_department_name),
            function ($id) {
                return $id > 0;
            }
        )));

        $poll_department_name2 = array_values(array_unique(array_filter(
            array_map('intval', $poll_department_name2),
            function ($id) {
                return $id > 0;
            }
        )));

        // Calculate deleted and newly added departments
        $department_to_delete = array_diff(
            $poll_department_name2,
            $poll_department_name
        );

        $department_to_insert = array_diff(
            $poll_department_name,
            $poll_department_name2
        );

        // Delete unselected departments
        foreach ($department_to_delete as $department_del_id) {

            $stmt = $pdo->prepare("
                DELETE FROM poll_department_mapping
                WHERE poll_titles_id = ?
                AND department_id = ?
            ");

            $stmt->execute([
                $poll_titles_id,
                $department_del_id
            ]);
        }

        // Insert newly selected departments
        foreach ($department_to_insert as $department_new_id) {

            if ($department_new_id > 0) {

                $stmt = $pdo->prepare("
                    INSERT INTO poll_department_mapping
                    (poll_titles_id, department_id)
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $poll_titles_id,
                    $department_new_id
                ]);
            }
        }


        /*---------------------------------
          BRANCH UPDATE
        ---------------------------------*/

        // Remove empty and zero branch IDs
        $poll_branch_name = array_values(array_unique(array_filter(
            array_map('intval', $poll_branch_name),
            function ($id) {
                return $id > 0;
            }
        )));

        $poll_branch_name2 = array_values(array_unique(array_filter(
            array_map('intval', $poll_branch_name2),
            function ($id) {
                return $id > 0;
            }
        )));

        // Calculate deleted and newly added branches
        $branch_to_delete = array_diff(
            $poll_branch_name2,
            $poll_branch_name
        );

        $branch_to_insert = array_diff(
            $poll_branch_name,
            $poll_branch_name2
        );

        // Delete unselected branches
        foreach ($branch_to_delete as $branch_del_id) {

            $stmt = $pdo->prepare("
                DELETE FROM poll_branch_mapping
                WHERE poll_titles_id = ?
                AND branch_id = ?
            ");

            $stmt->execute([
                $poll_titles_id,
                $branch_del_id
            ]);
        }

        // Insert newly selected branches
        foreach ($branch_to_insert as $branch_new_id) {

            if ($branch_new_id > 0) {

                $stmt = $pdo->prepare("
                    INSERT INTO poll_branch_mapping
                    (poll_titles_id, branch_id)
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $poll_titles_id,
                    $branch_new_id
                ]);
            }
        }


        /*---------------------------------
          DELETE OLD OPTIONS
        ---------------------------------*/

        $stmt = $pdo->prepare("
            DELETE FROM poll_options_mapping
            WHERE poll_titles_id = ?
        ");

        $stmt->execute([$poll_titles_id]);

        $result = 1;

    } else {

        /*---------------------------------
          INSERT poll_titles
        ---------------------------------*/

        $stmt = $pdo->prepare("
            INSERT INTO poll_titles
            (
                company_id,
                start_date_time,
                end_date_time,
                poll_title,
                poll_description,
                selection_type,
                poll_status,
                insert_login_id,
                created_date
            )
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $poll_company_name,
            $poll_start_date,
            $poll_end_date,
            $poll_title,
            $poll_description,
            $selection_type,
            0,
            $user_id
        ]);

        $poll_titles_id = $pdo->lastInsertId();


        /*---------------------------------
          INSERT DEPARTMENT MAPPING
        ---------------------------------*/

        foreach ($poll_department_name as $department_id) {

            $department_id = (int)trim($department_id);

            if ($department_id > 0) {

                $stmt = $pdo->prepare("
                    INSERT INTO poll_department_mapping
                    (poll_titles_id, department_id)
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $poll_titles_id,
                    $department_id
                ]);
            }
        }


        /*---------------------------------
          INSERT BRANCH MAPPING
        ---------------------------------*/

        foreach ($poll_branch_name as $branch_id) {

            $branch_id = (int)trim($branch_id);

            if ($branch_id > 0) {

                $stmt = $pdo->prepare("
                    INSERT INTO poll_branch_mapping
                    (poll_titles_id, branch_id)
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $poll_titles_id,
                    $branch_id
                ]);
            }
        }

        $result = 2;
    }


    /*---------------------------------
      INSERT POLL OPTIONS MAPPING
    ---------------------------------*/

    foreach ($poll_options as $option) {

        $option = trim($option);

        if ($option != '') {

            $stmt = $pdo->prepare("
                INSERT INTO poll_options_mapping
                (poll_titles_id, poll_options)
                VALUES (?, ?)
            ");

            $stmt->execute([
                $poll_titles_id,
                $option
            ]);
        }
    }


    /*---------------------------------
      COMMIT TRANSACTION
    ---------------------------------*/

    $pdo->commit();

    echo json_encode($result);

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo json_encode([
        'status' => false,
        'message' => $e->getMessage()
    ]);
}

?>
