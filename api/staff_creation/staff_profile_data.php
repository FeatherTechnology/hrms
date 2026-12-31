<?php
require '../../ajaxconfig.php';

$id = $_POST['id'];

$result = array();

/* ===============================
   STAFF + LAST OCCUPATION INFO
=================================*/
$qry = $pdo->query("
    SELECT 
        sc.*,
        oi.branch_id,
        oi.department,
        oi.team,
        oi.designation,
        oi.off_type,
        oi.branch_admin,
        oi.branch,
        oi.total_ctc,
        oi.annual_ctc,
        oi.shift,
        oi.ot_payment, 
        oi.ot_per_day,
        oi.assigned_branches,
        oi.pf_available,
        oi.esi_available,
        oi.pt_available,
        cc.company_name,
        bc.branch_name,
        dc.department_name,
        dsc.designation as designation_name,
        tc.team_name,
        oi.id as occ_id

    FROM staff_creation sc
    

    LEFT JOIN occupation_info oi 
        ON oi.id = (
            SELECT MAX(id)
            FROM occupation_info
            WHERE staff_profile_id = sc.id AND effective_from <= NOW()
        )
    LEFT JOIN company_creation cc on cc.id = oi.company_id 

    LEFT JOIN branch_creation bc  ON bc.id = oi.branch_id

    LEFT JOIN department_creation dc  ON dc.id = oi.department

    LEFT JOIN designation_creation dsc  ON dsc.id = oi.designation

    LEFT JOIN team_name_creation tc  ON tc.id = oi.team

    WHERE sc.id = '$id'
");

if ($qry->rowCount() > 0) {
    $result = $qry->fetch(PDO::FETCH_ASSOC);
}

/* ===============================
   LAST CTC INFO (same created_date batch)
=================================*/
$ctcQry = $pdo->query("
    SELECT *
    FROM staff_ctc_info
    WHERE staff_profile_id = '$id'
    AND created_date = (
        SELECT MAX(created_date)
        FROM staff_ctc_info
        WHERE staff_profile_id = '$id'
    )
");

$ctcData = array();

if ($ctcQry->rowCount() > 0) {
    $ctcData = $ctcQry->fetchAll(PDO::FETCH_ASSOC);
}

/* ===============================
   FINAL RESPONSE
=================================*/
echo json_encode([
    'staff' => $result,
    'ctc'   => $ctcData
]);

$pdo = null;
