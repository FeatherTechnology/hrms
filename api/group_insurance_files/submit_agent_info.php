
<?php
require '../../ajaxconfig.php';
@session_start();

$group_insurance_id = $_POST['group_insurance_id'] ?? '';
$agent_name = $_POST['agent_name'] ?? '';
$ag_company = $_POST['ag_company'] ?? '';
$ag_remark = $_POST['ag_remark'] ?? '';
$ag_designation = $_POST['ag_designation'] ?? '';
$contact_number = $_POST['contact_number'] ?? '';
$mailid = $_POST['mailid'] ?? '';
$user_id = $_SESSION['user_id'] ?? '';
$agent_id = $_POST['agent_id'] ?? '';

$result = 0;

try {
    if ($agent_id != '') {

        $sql = "UPDATE group_agent_info SET
                    group_insurance_id = :group_insurance_id,
                    agent_name = :agent_name,
                    ag_company = :ag_company,
                    ag_designation = :ag_designation,
                    contact_number = :contact_number,
                    mailid = :mailid,
                    ag_remark = :ag_remark,
                    update_login_id = :update_login_id,
                    updated_on = NOW()
                WHERE id = :agent_id";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':group_insurance_id' => $group_insurance_id,
            ':agent_name' => $agent_name,
            ':ag_company' => $ag_company,
            ':ag_designation' => $ag_designation,
            ':contact_number' => $contact_number,
            ':mailid' => $mailid,
            ':ag_remark' => $ag_remark,
            ':update_login_id' => $user_id,
            ':agent_id' => $agent_id
        ]);

        $result = 1;

    } else {

        $sql = "INSERT INTO group_agent_info
                    (
                        group_insurance_id,
                        agent_name,
                        ag_company,
                        ag_designation,
                        contact_number,
                        mailid,
                        ag_remark,
                        insert_login_id,
                        created_on
                    )
                VALUES
                    (
                        :group_insurance_id,
                        :agent_name,
                        :ag_company,
                        :ag_designation,
                        :contact_number,
                        :mailid,
                        :ag_remark,
                        :insert_login_id,
                        NOW()
                    )";

        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ':group_insurance_id' => $group_insurance_id,
            ':agent_name' => $agent_name,
            ':ag_company' => $ag_company,
            ':ag_designation' => $ag_designation,
            ':contact_number' => $contact_number,
            ':mailid' => $mailid,
            ':ag_remark' => $ag_remark,
            ':insert_login_id' => $user_id
        ]);

        $result = 2;
    }

} catch (PDOException $e) {
    error_log("Group Agent Error: " . $e->getMessage());
    $result = 0;
}

echo json_encode($result);
