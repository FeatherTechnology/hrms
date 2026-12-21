
<?php

require '../../ajaxconfig.php';
session_start();
header('Content-Type: application/json');
$response = [];
try {
    $id = (int) ($_POST['id'] ?? 0);
    if ($id <= 0) {
        echo json_encode([
            'status' => false,
            'message' => 'Invalid penalty ID'
        ]);
        exit;
    }

    $sql = "
        SELECT
            sp.id,
            sp.company_id,
            sp.staff_id,
            sp.penalty_type,
            sp.penalty_amount,
            sp.ded_frm_salary,
            sp.ded_start_month,
            sp.ded_amount,

            cc.company_name,
            sc.staff_name,

           CASE
                WHEN sp.ded_start_month IS NULL
                    OR sp.ded_start_month = '0000-00-00'
                    OR DATE_FORMAT(sp.ded_start_month, '%Y-%m')
                        >= DATE_FORMAT(CURDATE(), '%Y-%m')
                THEN 1
                ELSE 0
            END AS is_editable

        FROM staff_penalty sp

        LEFT JOIN company_creation cc
            ON cc.id = sp.company_id

        LEFT JOIN staff_creation sc
            ON sc.id = sp.staff_id

        WHERE sp.id = ?
        LIMIT 1
    ";

    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id]);

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($row) {

        // Convert date into YYYY-MM format for month input
        $row['ded_start_month'] = !empty($row['ded_start_month'])
            ? date('Y-m', strtotime($row['ded_start_month']))
            : '';

        $row['is_editable'] = (int) $row['is_editable'];

        $response = [
            'status' => true,
            'data' => $row
        ];

    } else {

        $response = [
            'status' => false,
            'message' => 'Penalty record not found'
        ];

    }

} catch (PDOException $e) {

    $response = [
        'status' => false,
        'message' => 'Database error',
        'error' => $e->getMessage()
    ];

}

echo json_encode($response);

$pdo = null;
