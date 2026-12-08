
<?php
require "../../ajaxconfig.php";
@session_start();

header('Content-Type: application/json');

$user_id = $_SESSION['user_id'] ?? '';

try {

    // ======================================
    // SESSION VALIDATION
    // ======================================

    if (empty($user_id)) {
        throw new Exception("Session expired. Please login again.");
    }

    // ======================================
    // GET POST VALUES
    // ======================================

    $company_id = intval($_POST['company_id'] ?? 0);

    $branch_id = $_POST['branch_id'] ?? '';
    $department_id = $_POST['department_id'] ?? '';

    $gift_month = trim($_POST['gift_month'] ?? '');

    $gifts = json_decode($_POST['gifts'] ?? '', true);

    // ======================================
    // VALIDATE COMPANY
    // ======================================

    // if ($company_id <= 0) {
    //     throw new Exception("Please select a company.");
    // }

    // if (empty($branch_id)) {
    //     throw new Exception("Please select a branch.");
    // }

    // if (empty($department_id)) {
    //     throw new Exception("Please select a department.");
    // }

    // ======================================
    // VALIDATE GIFT MONTH
    // ======================================

    if (!preg_match('/^\d{4}-\d{2}$/', $gift_month)) {
        throw new Exception("Invalid Gift Month.");
    }

    $monthDate = DateTime::createFromFormat(
        '!Y-m-d',
        $gift_month . '-01'
    );

    if (!$monthDate || $monthDate->format('Y-m') !== $gift_month) {
        throw new Exception("Invalid Gift Month.");
    }

    $effective_month = $monthDate->format('Y-m-d');

    // ======================================
    // VALIDATE GIFTS
    // ======================================

    if (!is_array($gifts) || empty($gifts)) {
        throw new Exception("No staff gift details received.");
    }

    // ======================================
    // START TRANSACTION
    // ======================================

    $pdo->beginTransaction();

    // ======================================
    // INSERT PARENT TABLE
    // ======================================

    $insertCreation = $pdo->prepare("
        INSERT INTO staff_gift_creation
        (
            company_id,
            branch_id,
            department_id,
            gift_month,
            status,
            insert_login_id,
            created_date
        )
        VALUES (?, ?, ?, ?,0, ?, NOW())
    ");

    $insertCreation->execute([
        $company_id,
        is_array($branch_id) ? implode(',', $branch_id) : $branch_id,
        is_array($department_id) ? implode(',', $department_id) : $department_id,
        $effective_month,
        $user_id
    ]);

    // Get parent table ID
    $staff_gift_creation_id = $pdo->lastInsertId();

    if (!$staff_gift_creation_id) {
        throw new Exception("Failed to create staff gift record.");
    }

    // ======================================
    // PREPARE STAFF VALIDATION
    // ======================================

    $checkStaff = $pdo->prepare("
        SELECT id
        FROM staff_creation
        WHERE id = ?
        LIMIT 1
    ");

    // ======================================
    // PREPARE CHILD TABLE INSERT
    // ======================================

    $insertGift = $pdo->prepare("
        INSERT INTO staff_gifts
        (
            staff_gift_creation_id,
            staff_profile_id,
            gift_month,
            gift_items,
            gift_value,
            insert_login_id,
            created_date
        )
        VALUES (?, ?, ?, ?, ?, ?, NOW())

        ON DUPLICATE KEY UPDATE
            gift_items = VALUES(gift_items),
            gift_value = VALUES(gift_value),
            insert_login_id = VALUES(insert_login_id),
            created_date = NOW()
    ");

    // ======================================
    // SAVE STAFF GIFT DETAILS
    // ======================================

    $saved_count = 0;
    $processed_staff = [];

    foreach ($gifts as $gift) {

        $staff_profile_id = intval(
            $gift['staff_profile_id'] ?? 0
        );

        $gift_items = trim(
            $gift['gift_items'] ?? ''
        );

        $gift_value = $gift['gift_value'] ?? '';

        // Validate staff ID
        if ($staff_profile_id <= 0) {
            throw new Exception("Invalid Staff ID.");
        }

        // Avoid duplicate staff entries
        if (isset($processed_staff[$staff_profile_id])) {
            throw new Exception("Duplicate staff gift details received.");
        }

        $processed_staff[$staff_profile_id] = true;

        // Validate gift items
        if ($gift_items === '') {
            throw new Exception("Gift Items cannot be empty.");
        }

        // Validate gift value
        if (
            $gift_value === '' ||
            !is_numeric($gift_value) ||
            !is_finite((float)$gift_value) ||
            (float)$gift_value < 0
        ) {
            throw new Exception("Please enter a valid Gift Value.");
        }

        // Check staff exists
        $checkStaff->execute([$staff_profile_id]);

        if (!$checkStaff->fetchColumn()) {
            throw new Exception(
                "Invalid Staff Profile ID: " . $staff_profile_id
            );
        }

        // Insert child record with parent ID
        $insertGift->execute([
            $staff_gift_creation_id,
            $staff_profile_id,
            $effective_month,
            $gift_items,
            $gift_value,
            $user_id
        ]);

        $saved_count++;
    }

    // ======================================
    // COMMIT TRANSACTION
    // ======================================

    $pdo->commit();

    echo json_encode([
        "status" => "success",
        "message" => $saved_count . " staff gift records saved successfully.",
        "staff_gift_creation_id" => $staff_gift_creation_id,
        "saved_count" => $saved_count
    ]);

    exit;

} catch (Exception $e) {

    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }

    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);

    exit;
}
?>
