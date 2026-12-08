
<?php
require "../../ajaxconfig.php";
header('Content-Type: application/json');

$staff_profile_id = (int)($_POST['staff_profile_id'] ?? 0);
$from_date = trim($_POST['from_date'] ?? '');

if (!$staff_profile_id || !$from_date) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid staff details']);
    exit;
}

try {
    $from_date = explode('T', $from_date)[0];

    if (preg_match('/^\d{4}-\d{2}-\d{2}$/', $from_date)) {
        $selected_date = $from_date;
    } elseif (preg_match('/^\d{2}-\d{2}-\d{4}$/', $from_date)) {
        $selected_date = DateTime::createFromFormat('d-m-Y', $from_date)->format('Y-m-d');
    } else {
        throw new Exception("Invalid date format");
    }
    $selected_month_start = date('Y-m-01', strtotime($selected_date));
    $selected_month_end = date('Y-m-t', strtotime($selected_date));
    $current_month_start = date('Y-m-01');
    $yesterday = date('Y-m-d', strtotime('-1 day'));

    if ($selected_month_start == $current_month_start) {
        $month_start = $selected_month_start;
        $month_end = $yesterday;
    } else {
        $month_start = $selected_month_start;
        $month_end = $selected_month_end;
    }

    if ($month_end < $month_start) {
        $calendar_days = 0;
    } else {
        $calendar_days = (int)((strtotime($month_end) - strtotime($month_start)) / 86400) + 1;
    }

    $attendance_dates = [];

    if ($calendar_days > 0) {
        $attendance = $pdo->prepare("SELECT DISTINCT DATE(COALESCE(entry_time, updated_time)) AS attendance_date
            FROM attendance
            WHERE staff_profile_id = :staff_profile_id
            AND DATE(COALESCE(entry_time, updated_time)) BETWEEN :month_start AND :month_end");

        $attendance->execute([
            ':staff_profile_id' => $staff_profile_id,
            ':month_start' => $month_start,
            ':month_end' => $month_end
        ]);

        while ($row = $attendance->fetch(PDO::FETCH_ASSOC)) {
            $attendance_dates[$row['attendance_date']] = true;
        }
    }

    $regularization_dates = [];

    if ($calendar_days > 0) {
        $regularization = $pdo->prepare("SELECT req_type, leave_type, leave_period, from_date, to_date, status
            FROM regularization
            WHERE staff_profile_id = :staff_profile_id
            AND(status IN (1,3) AND req_type IN (1, 3, 5))
            AND DATE(from_date) <= :month_end
            AND DATE(to_date) >= :month_start");

        $regularization->execute([
            ':staff_profile_id' => $staff_profile_id,
            ':month_start' => $month_start,
            ':month_end' => $month_end
        ]);

        while ($row = $regularization->fetch(PDO::FETCH_ASSOC)) {
            $start = max($month_start, date('Y-m-d', strtotime($row['from_date'])));
            $end = min($month_end, date('Y-m-d', strtotime($row['to_date'])));

            $date = $start;

            while ($date <= $end) {
                $type = (int)$row['req_type'];
                $status = (int)$row['status'];

                if ($status == 4) {
                    $category = 'lop';
                } elseif ($type == 1 && (int)$row['leave_type'] == 0) {
                    $category = 'lop';
                } elseif ($type == 1) {
                    $category = 'leave';
                } elseif ($type == 3) {
                    $category = 'weekoff';
                } elseif ($type == 5) {
                    $category = 'holiday';
                } else {
                    $date = date('Y-m-d', strtotime($date . ' +1 day'));
                    continue;
                }

                $days = ($start == $end && (int)$row['leave_period'] != 3) ? 0.5 : 1;

                if (!isset($regularization_dates[$date]) || $status == 4) {
                    $regularization_dates[$date] = [
                        'category' => $category,
                        'days' => $days
                    ];
                }

                $date = date('Y-m-d', strtotime($date . ' +1 day'));
            }
        }
    }

    $present_days = 0;
    $paid_leave_days = 0;
    $weekoff_days = 0;
    $holiday_days = 0;
    $lop_days = 0;

    $date = $month_start;

    while ($date <= $month_end) {
        if (isset($attendance_dates[$date])) {
            $present_days++;
        } elseif (isset($regularization_dates[$date])) {
            $reg = $regularization_dates[$date];

            if ($reg['category'] == 'leave') {
                $paid_leave_days += $reg['days'];
            } elseif ($reg['category'] == 'weekoff') {
                $weekoff_days += $reg['days'];
            } elseif ($reg['category'] == 'holiday') {
                $holiday_days += $reg['days'];
            } elseif ($reg['category'] == 'lop') {
                $lop_days += $reg['days'];
            }
        } else {
            $lop_days++;
        }

        $date = date('Y-m-d', strtotime($date . ' +1 day'));
    }

    $payable_days = min(30, $present_days + $paid_leave_days + $weekoff_days + $holiday_days);

    echo json_encode([
        'status' => 'success',
        'data' => [
            'month' => date('F Y', strtotime($selected_date)),
            'calendar_days' => $calendar_days,
            'present_days' => $present_days,
            'paid_leave_days' => $paid_leave_days,
            'weekoff_days' => $weekoff_days,
            'holiday_days' => $holiday_days,
            'lop_days' => $lop_days,
            'payable_days' => $payable_days
        ]
    ]);

} catch (Throwable $e) {
    error_log($e->getMessage());
    echo json_encode([
        'status' => 'error',
        'message' => 'Unable to calculate attendance details'
    ]);
}
?>
