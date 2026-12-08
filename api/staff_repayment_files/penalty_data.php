
<?php
require '../../ajaxconfig.php';

header('Content-Type: application/json');

$id = (int)($_POST['id'] ?? 0);

if ($id <= 0) {
    echo json_encode(['staff' => []]);
    exit;
}

try {
    $stmt = $pdo->prepare("
        SELECT
            sp.*,
            sc.staff_name,
            cc.company_name,
            oi.branch_id,
            oi.department

        FROM staff_penalty sp

        LEFT JOIN staff_creation sc
            ON sc.id = sp.staff_id

        LEFT JOIN company_creation cc
            ON cc.id = sp.company_id

        LEFT JOIN occupation_info oi
            ON oi.id = (
                SELECT oi2.id
                FROM occupation_info oi2
                WHERE oi2.staff_profile_id = sp.staff_id
                  AND oi2.effective_from <= CURDATE()
                ORDER BY oi2.effective_from DESC, oi2.id DESC
                LIMIT 1
            )

        WHERE sp.id = :id
        LIMIT 1
    ");

    $stmt->execute([':id' => $id]);

    $result = $stmt->fetch(PDO::FETCH_ASSOC) ?: [];

    echo json_encode([
        'staff' => $result
    ]);

} catch (PDOException $e) {
    error_log("Penalty Data Error: " . $e->getMessage());

    echo json_encode([
        'staff' => []
    ]);
}

$pdo = null;
?>
