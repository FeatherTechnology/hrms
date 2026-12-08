
<?php
require '../../ajaxconfig.php';

$group_insurance_id = $_POST['group_insurance_id'] ?? '';

$family_list_arr = [];
$i = 0;

$stmt = $pdo->prepare("SELECT * FROM group_agent_info WHERE group_insurance_id = :group_insurance_id");
$stmt->execute([
    ':group_insurance_id' => $group_insurance_id
]);

while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {

    $action_buttons = "<span class='icon-border_color agentActionBtn' value='" . $row['id'] . "'></span>&nbsp;&nbsp;&nbsp;";
    $action_buttons .= "<span class='icon-delete agentDeleteBtn' value='" . $row['id'] . "'></span>";

    $family_list_arr[$i]['id'] = $row['id'];
    $family_list_arr[$i]['agent_name'] = $row['agent_name'];
    $family_list_arr[$i]['ag_company'] = $row['ag_company'];
    $family_list_arr[$i]['ag_designation'] = $row['ag_designation'];
    $family_list_arr[$i]['contact_number'] = $row['contact_number'];
    $family_list_arr[$i]['mailid'] = $row['mailid'];
    $family_list_arr[$i]['ag_remark'] = $row['ag_remark'];
    $family_list_arr[$i]['action'] = $action_buttons;

    $i++;
}

echo json_encode($family_list_arr);

$pdo = null;
?>

