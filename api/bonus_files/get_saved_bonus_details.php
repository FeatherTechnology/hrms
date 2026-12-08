
<?php
require "../../ajaxconfig.php";

$company_id = (int)($_POST['company_id'] ?? 0);
$bonus_id = (int)($_POST['bonus_id'] ?? 0);
$branch_id = (int)($_POST['branch_id'] ?? 0);
$department_id = (int)($_POST['department_id'] ?? 0);
$team_id = (int)($_POST['team_id'] ?? 0);
$designation_id = (int)($_POST['designation_id'] ?? 0);

try {

    $check = $pdo->prepare("SELECT id, company_id, bonus_name, from_month, to_month, bonus_percentage, probation_period, staff_status
    FROM bonus_creation
    WHERE id = :bonus_id AND company_id = :company_id");

    $check->execute([
        ':bonus_id' => $bonus_id,
        ':company_id' => $company_id
    ]);

    $bonus = $check->fetch(PDO::FETCH_ASSOC);

    if (!$bonus) {
        echo json_encode([
            'status' => 'error',
            'message' => 'Bonus record not found'
        ]);
        exit;
    }

    $from_month = $bonus['from_month'];
    $to_month = $bonus['to_month'];
    $bonus_percentage = (float)$bonus['bonus_percentage'];
    $probation_period = (int)$bonus['probation_period'];

    // Generate bonus months
    $months = [];
    $start = new DateTime($from_month . '-01');
    $end = new DateTime($to_month . '-01');

    while ($start <= $end) {
        $months[] = $start->format('Y-m');
        $start->modify('+1 month');
    }

    $sql = "SELECT
                bd.id AS bonus_detail_id,
                bd.staff_profile_id AS id,
                sc.staff_id,
                sc.staff_name,
                sc.joining_date,
                bd.total_earned,
                bd.earned_bonus,
                bd.approved_bonus,
                oi.branch_id,
                oi.department,
                oi.team,
                oi.designation,
                bc.branch_name,
                dc.department_name,
                tc.team_name,
                dsc.designation AS designation_name
            FROM bonus_approval_details bd
            JOIN staff_creation sc ON sc.id = bd.staff_profile_id
            LEFT JOIN (
                SELECT oi1.*
                FROM occupation_info oi1
                INNER JOIN (
                    SELECT staff_profile_id, MAX(id) AS latest_id
                    FROM occupation_info
                    GROUP BY staff_profile_id
                ) latest ON latest.latest_id = oi1.id
            ) oi ON oi.staff_profile_id = bd.staff_profile_id
            LEFT JOIN branch_creation bc ON bc.id = oi.branch_id
            LEFT JOIN department_creation dc ON dc.id = oi.department
            LEFT JOIN team_name_creation tc ON tc.id = oi.team
            LEFT JOIN designation_creation dsc ON dsc.id = oi.designation
            WHERE bd.bonus_id = :bonus_id
            AND sc.company_id = :company_id";

    $params = [
        ':bonus_id' => $bonus_id,
        ':company_id' => $company_id
    ];

    if ($branch_id > 0) {
        $sql .= " AND oi.branch_id = :branch_id";
        $params[':branch_id'] = $branch_id;
    }

    if ($department_id > 0) {
        $sql .= " AND oi.department = :department_id";
        $params[':department_id'] = $department_id;
    }

    if ($team_id > 0) {
        $sql .= " AND oi.team = :team_id";
        $params[':team_id'] = $team_id;
    }

    if ($designation_id > 0) {
        $sql .= " AND oi.designation = :designation_id";
        $params[':designation_id'] = $designation_id;
    }

    $sql .= " ORDER BY sc.staff_name ASC";

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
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

                $payable_dates = [];

                foreach ($attendance_records as $attendance_date) {
                    $payable_dates[$attendance_date] = 1;
                }

                // Get approved regularization records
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

                    if ($req_type == 1 && (int)$reg['leave_type'] == 0) {
                        continue;
                    }

                    if ($req_type == 1 || $req_type == 3 || $req_type == 5) {
                        $leave_period = (int)$reg['leave_period'];
                        $day_value = ($leave_period == 1 || $leave_period == 2) ? 0.5 : 1;
                    } else {
                        continue;
                    }

                    while ($reg_start <= $reg_end) {
                        $reg_date = $reg_start->format('Y-m-d');

                        $payable_dates[$reg_date] = max(
                            $payable_dates[$reg_date] ?? 0,
                            $day_value
                        );

                        $reg_start->modify('+1 day');
                    }
                }

                $payable_days = array_sum($payable_dates);
                $payable_days = max(0, min(30, $payable_days));

                $monthly_earning = min(
                    $total_ctc,
                    $daily_ctc * $payable_days
                );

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

        $result[] = [
            'id' => $staff['id'],
            'staff_id' => $staff['staff_id'],
            'staff_name' => $staff['staff_name'],
            'joining_date' => $staff_joining_date,
            'branch_name' => $staff['branch_name'],
            'department_name' => $staff['department_name'],
            'team_name' => $staff['team_name'],
            'designation_name' => $staff['designation_name'],
            'monthly_data' => $monthly_data,
            'total_earned' => $total_earned,
            'earned_bonus' => $total_earned_bonus,
            'approved_bonus' => $staff['approved_bonus']
        ];
    }

    echo json_encode([
        'status' => 'success',
        'staff' => $result,
        'months' => $months,
        'bonus' => $bonus
    ]);
} catch (Throwable $e) {

    error_log($e->getMessage());

    echo json_encode([
        'status' => 'error',
        'message' => 'Unable to fetch saved bonus details'
    ]);
}
?>
