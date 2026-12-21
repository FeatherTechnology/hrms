
<?php

require '../../ajaxconfig.php';
@session_start();

try {

    $pdo->beginTransaction();

    $feedback_config_company_name = $_POST['feedback_config_company_name'];

    $feedback_config_branch_name = $_POST['feedback_config_branch_name'] ?? [];
    $feedback_config_branch_name2 = $_POST['feedback_config_branch_name2'] ?? [];

    $feedback_config_branch_name = is_array($feedback_config_branch_name)
        ? $feedback_config_branch_name
        : explode(',', $feedback_config_branch_name);

    $feedback_config_branch_name2 = is_array($feedback_config_branch_name2)
        ? $feedback_config_branch_name2
        : explode(',', $feedback_config_branch_name2);

    $feedback_config_department_name = $_POST['feedback_config_department_name'] ?? [];
    $feedback_config_department_name2 = $_POST['feedback_config_department_name2'] ?? [];

    $feedback_config_department_name = is_array($feedback_config_department_name)
        ? $feedback_config_department_name
        : explode(',', $feedback_config_department_name);

    $feedback_config_department_name2 = is_array($feedback_config_department_name2)
        ? $feedback_config_department_name2
        : explode(',', $feedback_config_department_name2);

    $feedback_config_start_date = $_POST['feedback_config_start_date'];
    $feedback_config_end_date = $_POST['feedback_config_end_date'];
    $feedback_title = trim($_POST['feedback_title']);

    $feedback_questions = isset($_POST['feedback_questions'])
        ? $_POST['feedback_questions']
        : [];

    $user_id = $_SESSION['user_id'];
    $feedback_titles_id = $_POST['feedback_titles_id'];

    $result = 0;


    /*---------------------------------
        UPDATE FEEDBACK TITLE
    ---------------------------------*/

    if ($feedback_titles_id != '') {

        $stmt = $pdo->prepare("
            UPDATE feedback_titles
            SET
                company_id = ?,
                start_date_time = ?,
                end_date_time = ?,
                feedback_title = ?,
                update_login_id = ?,
                updated_date = NOW()
            WHERE id = ?
        ");

        $stmt->execute([
            $feedback_config_company_name,
            $feedback_config_start_date,
            $feedback_config_end_date,
            $feedback_title,
            $user_id,
            $feedback_titles_id
        ]);


        /*---------------------------------
            DEPARTMENT UPDATE
        ---------------------------------*/

        // Remove empty and zero department IDs
        $feedback_config_department_name = array_values(array_unique(array_filter(
            array_map('intval', $feedback_config_department_name),
            function ($id) {
                return $id > 0;
            }
        )));

        $feedback_config_department_name2 = array_values(array_unique(array_filter(
            array_map('intval', $feedback_config_department_name2),
            function ($id) {
                return $id > 0;
            }
        )));

        // Calculate deleted and newly added departments
        $department_to_delete = array_diff(
            $feedback_config_department_name2,
            $feedback_config_department_name
        );

        $department_to_insert = array_diff(
            $feedback_config_department_name,
            $feedback_config_department_name2
        );

        // Delete unselected departments
        foreach ($department_to_delete as $department_del_id) {

            $stmt = $pdo->prepare("
                DELETE FROM feedback_department_mapping
                WHERE feedback_titles_id = ?
                AND department_id = ?
            ");

            $stmt->execute([
                $feedback_titles_id,
                $department_del_id
            ]);
        }

        // Insert newly selected departments
        foreach ($department_to_insert as $department_new_id) {

            if ($department_new_id > 0) {

                $stmt = $pdo->prepare("
                    INSERT INTO feedback_department_mapping
                    (feedback_titles_id, department_id)
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $feedback_titles_id,
                    $department_new_id
                ]);
            }
        }


        /*---------------------------------
            BRANCH UPDATE
        ---------------------------------*/

        // Remove empty and zero branch IDs
        $feedback_config_branch_name = array_values(array_unique(array_filter(
            array_map('intval', $feedback_config_branch_name),
            function ($id) {
                return $id > 0;
            }
        )));

        $feedback_config_branch_name2 = array_values(array_unique(array_filter(
            array_map('intval', $feedback_config_branch_name2),
            function ($id) {
                return $id > 0;
            }
        )));

        // Calculate deleted and newly added branches
        $branch_to_delete = array_diff(
            $feedback_config_branch_name2,
            $feedback_config_branch_name
        );

        $branch_to_insert = array_diff(
            $feedback_config_branch_name,
            $feedback_config_branch_name2
        );

        // Delete unselected branches
        foreach ($branch_to_delete as $branch_del_id) {

            $stmt = $pdo->prepare("
                DELETE FROM feedback_branch_mapping
                WHERE feedback_titles_id = ?
                AND branch_id = ?
            ");

            $stmt->execute([
                $feedback_titles_id,
                $branch_del_id
            ]);
        }

        // Insert newly selected branches
        foreach ($branch_to_insert as $branch_new_id) {

            if ($branch_new_id > 0) {

                $stmt = $pdo->prepare("
                    INSERT INTO feedback_branch_mapping
                    (feedback_titles_id, branch_id)
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $feedback_titles_id,
                    $branch_new_id
                ]);
            }
        }


        /*---------------------------------
            DELETE OLD QUESTIONS
        ---------------------------------*/

        $stmt = $pdo->prepare("
            DELETE FROM feedback_questions_mapping
            WHERE feedback_titles_id = ?
        ");

        $stmt->execute([$feedback_titles_id]);

    } else {


        /*---------------------------------
            INSERT FEEDBACK TITLE
        ---------------------------------*/

        $stmt = $pdo->prepare("
            INSERT INTO feedback_titles
            (
                company_id,
                start_date_time,
                end_date_time,
                feedback_title,
                feedback_status,
                insert_login_id,
                created_date
            )
            VALUES (?, ?, ?, ?, ?, ?, NOW())
        ");

        $stmt->execute([
            $feedback_config_company_name,
            $feedback_config_start_date,
            $feedback_config_end_date,
            $feedback_title,
            0,
            $user_id
        ]);

        $feedback_titles_id = $pdo->lastInsertId();


        /*---------------------------------
            INSERT DEPARTMENT MAPPING
        ---------------------------------*/

        foreach ($feedback_config_department_name as $department_id) {

            $department_id = (int)trim($department_id);

            if ($department_id > 0) {

                $stmt = $pdo->prepare("
                    INSERT INTO feedback_department_mapping
                    (feedback_titles_id, department_id)
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $feedback_titles_id,
                    $department_id
                ]);
            }
        }


        /*---------------------------------
            INSERT BRANCH MAPPING
        ---------------------------------*/

        foreach ($feedback_config_branch_name as $branch_id) {

            $branch_id = (int)trim($branch_id);

            if ($branch_id > 0) {

                $stmt = $pdo->prepare("
                    INSERT INTO feedback_branch_mapping
                    (feedback_titles_id, branch_id)
                    VALUES (?, ?)
                ");

                $stmt->execute([
                    $feedback_titles_id,
                    $branch_id
                ]);
            }
        }

    }


    /*---------------------------------
        INSERT FEEDBACK QUESTIONS
    ---------------------------------*/

    foreach ($feedback_questions as $question) {

        $question = trim($question);

        if ($question != '') {

            $stmt = $pdo->prepare("
                INSERT INTO feedback_questions_mapping
                (feedback_titles_id, feedback_questions)
                VALUES (?, ?)
            ");

            $stmt->execute([
                $feedback_titles_id,
                $question
            ]);
        }
    }


    /*---------------------------------
        RESULT
    ---------------------------------*/

    $result = 2;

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
