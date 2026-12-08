
<?php
require "../../ajaxconfig.php";
session_start();

$company_id = (int)($_POST['company_id'] ?? 0);
$from_month = $_POST['from_month'] ?? '';
$to_month = $_POST['to_month'] ?? '';
$staff_status = (int)($_POST['staff_status'] ?? 0);
$probation_period = (int)($_POST['probation_period'] ?? 0);
$bonus_percentage = (float)($_POST['bonus_percentage'] ?? 0);

if (!$company_id || !$from_month || !$to_month) {
    echo json_encode([]);
    exit;
}

$start = DateTime::createFromFormat('!Y-m', $from_month);
$end = DateTime::createFromFormat('!Y-m', $to_month);

if (!$start || !$end || $start > $end) {
    echo json_encode([]);
    exit;
}

$months = [];
$month_iterator = clone $start;

while ($month_iterator <= $end) {
    $months[] = $month_iterator->format('Y-m');
    $month_iterator->modify('+1 month');
}

$status_condition = ($staff_status == 1)
    ? "sc.status IN (1,2,3)"
    : "sc.status IN (1,2,3,4)";

$sql = "SELECT sc.id, sc.staff_id, sc.staff_name, sc.joining_date
        FROM staff_creation sc
        WHERE sc.company_id = :company_id
        AND $status_condition
        ORDER BY sc.staff_name";

$stmt = $pdo->prepare($sql);
$stmt->execute([':company_id' => $company_id]);
$staff_list = $stmt->fetchAll(PDO::FETCH_ASSOC);

$result = [];

foreach ($staff_list as $staff) {

    $staff_joining_date = $staff['joining_date'];
    $joining_month = date('Y-m', strtotime($staff_joining_date));

    $monthly_data = [];
    $total_earned = 0;
    $total_earned_bonus = 0;

    foreach ($months as $month) {

        $month_start = $month . '-01';
        $month_end = date('Y-m-t', strtotime($month_start));
        $calendar_days = 30;

        $month_diff = (
            ((int)date('Y', strtotime($month_start)) -
                (int)date('Y', strtotime($joining_month . '-01'))) * 12
        ) + (
            (int)date('m', strtotime($month_start)) -
            (int)date('m', strtotime($joining_month . '-01'))
        );

        $is_probation_completed = $month_diff >= $probation_period;

        $occupation_sql = "SELECT oi.*
            FROM occupation_info oi
            WHERE oi.staff_profile_id = :staff_profile_id
            AND oi.effective_from <= :month_end
            ORDER BY oi.effective_from DESC, oi.id DESC
            LIMIT 1";

        $occupation_stmt = $pdo->prepare($occupation_sql);
        $occupation_stmt->execute([
            ':staff_profile_id' => $staff['id'],
            ':month_end' => $month_end
        ]);

        $occupation = $occupation_stmt->fetch(PDO::FETCH_ASSOC);

        $monthly_earning = 0;
        $monthly_bonus = 0;

        if ($occupation && $is_probation_completed) {

            $total_ctc = (float)($occupation['total_ctc'] ?? 0);
            $daily_ctc = $total_ctc / 30;

            // Get attendance dates
            $attendance_sql = "SELECT DISTINCT
                    DATE(COALESCE(entry_time, updated_time)) AS attendance_date
                FROM attendance
                WHERE staff_profile_id = :staff_profile_id
                AND company_id = :company_id
                AND COALESCE(entry_time, updated_time) IS NOT NULL
                AND DATE(COALESCE(entry_time, updated_time)) BETWEEN :month_start AND :month_end";

            $attendance_stmt = $pdo->prepare($attendance_sql);
            $attendance_stmt->execute([
                ':staff_profile_id' => $staff['id'],
                ':company_id' => $company_id,
                ':month_start' => $month_start,
                ':month_end' => $month_end
            ]);

            $attendance_records = $attendance_stmt->fetchAll(PDO::FETCH_COLUMN);

            // Each attendance date counts as one payable day
            $payable_dates = [];

            foreach ($attendance_records as $attendance_date) {
                $payable_dates[$attendance_date] = 1;
            }

            // Get approved regularization records
            // Permission and OT are ignored
            $regularization_sql = "SELECT
                    req_type,
                    leave_type,
                    leave_period,
                    from_date,
                    to_date
                FROM regularization
                WHERE staff_profile_id = :staff_profile_id
                AND company_id = :company_id
                AND status = 1
                AND req_type IN (1,3,5)
                AND DATE(from_date) <= :month_end
                AND DATE(to_date) >= :month_start";

            $regularization_stmt = $pdo->prepare($regularization_sql);
            $regularization_stmt->execute([
                ':staff_profile_id' => $staff['id'],
                ':company_id' => $company_id,
                ':month_start' => $month_start,
                ':month_end' => $month_end
            ]);

            $regularization_records = $regularization_stmt->fetchAll(PDO::FETCH_ASSOC);

            foreach ($regularization_records as $reg) {

                $req_type = (int)$reg['req_type'];

                $reg_start = new DateTime(date('Y-m-d', strtotime($reg['from_date'])));
                $reg_end = new DateTime(date('Y-m-d', strtotime($reg['to_date'])));

                if ($reg_start < new DateTime($month_start)) {
                    $reg_start = new DateTime($month_start);
                }

                if ($reg_end > new DateTime($month_end)) {
                    $reg_end = new DateTime($month_end);
                }

                // LOP leave is not added.
                // Missing attendance automatically remains unpaid.
                if ($req_type == 1 && (int)$reg['leave_type'] == 0) {
                    continue;
                }

                // Determine payable regularization days
                if ($req_type == 1 || $req_type == 3 || $req_type == 5) {

                    $leave_period = (int)$reg['leave_period'];

                    $day_value = ($leave_period == 1 || $leave_period == 2)
                        ? 0.5
                        : 1;

                } else {
                    continue;
                }

                while ($reg_start <= $reg_end) {

                    $reg_date = $reg_start->format('Y-m-d');

                    // Do not count the same date twice
                    $payable_dates[$reg_date] = max(
                        $payable_dates[$reg_date] ?? 0,
                        $day_value
                    );

                    $reg_start->modify('+1 day');
                }
            }

            // Calculate total payable days
            $payable_days = array_sum($payable_dates);

            // Maximum payable days = 30
            $payable_days = max(0, min($calendar_days, $payable_days));

            // Monthly earned CTC
            $monthly_earning = min(
                $total_ctc,
                $daily_ctc * $payable_days
            );

            // Calculate bonus
            $monthly_bonus = ($monthly_earning * $bonus_percentage) / 100;
        }

        $monthly_data[$month] = [
            'earning' => $monthly_earning,
            'bonus' => $monthly_bonus,
            'occupation' => $occupation
        ];

        $total_earned += $monthly_earning;
        $total_earned_bonus += $monthly_bonus;
    }

    // Latest occupation information as of To Month
    $latest_occupation_sql = "SELECT
            oi.*,
            bc.branch_name,
            dc.department_name,
            dsc.designation AS designation_name,
            tc.team_name
        FROM occupation_info oi
        LEFT JOIN branch_creation bc ON bc.id = oi.branch_id
        LEFT JOIN department_creation dc ON dc.id = oi.department
        LEFT JOIN designation_creation dsc ON dsc.id = oi.designation
        LEFT JOIN team_name_creation tc ON tc.id = oi.team
        WHERE oi.staff_profile_id = :staff_profile_id
        AND oi.effective_from <= :month_end
        ORDER BY oi.effective_from DESC, oi.id DESC
        LIMIT 1";

    $latest_stmt = $pdo->prepare($latest_occupation_sql);
    $latest_stmt->execute([
        ':staff_profile_id' => $staff['id'],
        ':month_end' => date('Y-m-t', strtotime($to_month . '-01'))
    ]);

    $latest_occupation = $latest_stmt->fetch(PDO::FETCH_ASSOC);

    $result[] = [
        'id' => $staff['id'],
        'staff_id' => $staff['staff_id'],
        'staff_name' => $staff['staff_name'],
        'joining_date' => $staff_joining_date,
        'monthly_data' => $monthly_data,
        'total_earned' => $total_earned,
        'earned_bonus' => $total_earned_bonus,
        'approved_bonus' => 0,
        'occupation' => $latest_occupation
    ];
}

echo json_encode([
    'months' => $months,
    'staff' => $result
]);
