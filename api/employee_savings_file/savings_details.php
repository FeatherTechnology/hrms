<?php
require '../../ajaxconfig.php';

$id = $_POST['id'];

$result = array();

$current_month = date('Y-m-01');

/* ===============================
   EMPLOYEE SAVINGS + STAFF DETAILS
=================================*/

$qry = $pdo->prepare("
    SELECT 
        es.id,
        es.company_id,
        es.staff_id,
        es.int_rate_per_annam,
        es.int_rate_per_month,

        cc.company_name,
        bc.branch_name,
        dc.department_name,
        sc.staff_name,
        bc.id AS branch_id,
        dc.id AS department_id,

        esm.savings_amount AS current_savings_amount,
        esm.effective_month AS current_effective_month

    FROM employee_savings es

    LEFT JOIN staff_creation sc 
        ON sc.id = es.staff_id

    LEFT JOIN occupation_info oi 
        ON oi.id = (
            SELECT MAX(oi2.id)
            FROM occupation_info oi2
            WHERE oi2.staff_profile_id = es.staff_id
              AND oi2.effective_from <= NOW()
        )

    LEFT JOIN company_creation cc 
        ON cc.id = es.company_id

    LEFT JOIN branch_creation bc 
        ON bc.id = oi.branch_id

    LEFT JOIN department_creation dc 
        ON dc.id = oi.department

    LEFT JOIN savings_effective_month esm
        ON esm.employee_savings_id = es.id
        AND esm.effective_month = (
            SELECT MAX(esm2.effective_month)
            FROM savings_effective_month esm2
            WHERE esm2.employee_savings_id = es.id
              AND esm2.effective_month <= :current_month
        )

    WHERE es.id = :id
");

$qry->execute([
    ':current_month' => $current_month,
    ':id' => $id
]);

if ($qry->rowCount() > 0) {
    $result = $qry->fetch(PDO::FETCH_ASSOC);
}

/* ===============================
   FINAL RESPONSE
=================================*/

echo json_encode([
    'employee' => $result
]);

$pdo = null;
?>