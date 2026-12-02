<?php

require_once __DIR__ . '/../config/config.php';


/*
|--------------------------------------------------------------------------
| Default Dashboard Values
|--------------------------------------------------------------------------
*/

$dashboard = [

    'active_students' => 0,

    'total_collected' => 0,

    'pending_fees' => 0,

    'total_expenses' => 0,

    'monthly_fee_labels' => [],

    'monthly_fee_values' => [],

    'class_labels' => [],

    'class_values' => [],

    'recent_payments' => [],

    'fee_defaulters' => [],

    'latest_notices' => [],

    'students_at_risk' => 0,

    'attendance_alerts' => 0

];


/*
|--------------------------------------------------------------------------
| 1. Active Students
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM students
    WHERE status = :status
");

$stmt->execute([
    ':status' => USER_STATUS_ACTIVE
]);

$dashboard['active_students'] =
    (int) $stmt->fetchColumn();


/*
|--------------------------------------------------------------------------
| 2. Total Collected
|--------------------------------------------------------------------------
|
| Only successful/completed payments are counted.
|
*/

$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0)
    FROM payments
    WHERE status = 'success'
");

$stmt->execute();

$dashboard['total_collected'] =
    (float) $stmt->fetchColumn();


/*
|--------------------------------------------------------------------------
| 3. Pending Fees
|--------------------------------------------------------------------------
|
| Pending amount is calculated as:
|
| Total fee amount - successful payments
|
*/

$stmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(f.amount), 0)
        -
        COALESCE(
            (
                SELECT SUM(p.amount)
                FROM payments p
                WHERE p.student_id = f.student_id
                AND p.status = 'success'
            ),
            0
        )
    FROM fees f
");

$stmt->execute();

$pendingFees =
    (float) $stmt->fetchColumn();

$dashboard['pending_fees'] =
    max(0, $pendingFees);


/*
|--------------------------------------------------------------------------
| 4. Total Expenses
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT COALESCE(SUM(amount), 0)
    FROM expenses
");

$stmt->execute();

$dashboard['total_expenses'] =
    (float) $stmt->fetchColumn();


/*
|--------------------------------------------------------------------------
| 5. Monthly Fee Collection
|--------------------------------------------------------------------------
|
| Current year, January - December.
|
*/

$stmt = $pdo->prepare("
    SELECT
        MONTH(payment_date) AS payment_month,
        COALESCE(SUM(amount), 0) AS total
    FROM payments
    WHERE status = 'success'
      AND YEAR(payment_date) = YEAR(CURDATE())
    GROUP BY MONTH(payment_date)
    ORDER BY MONTH(payment_date)
");

$stmt->execute();

$monthlyData = $stmt->fetchAll();


$months = [
    1  => 'Jan',
    2  => 'Feb',
    3  => 'Mar',
    4  => 'Apr',
    5  => 'May',
    6  => 'Jun',
    7  => 'Jul',
    8  => 'Aug',
    9  => 'Sep',
    10 => 'Oct',
    11 => 'Nov',
    12 => 'Dec'
];


$monthlyValues = array_fill(0, 12, 0);


foreach ($monthlyData as $row) {

    $monthNumber =
        (int) $row['payment_month'];

    $monthlyValues[$monthNumber - 1] =
        (float) $row['total'];
}


$dashboard['monthly_fee_labels'] =
    array_values($months);

$dashboard['monthly_fee_values'] =
    $monthlyValues;


/*
|--------------------------------------------------------------------------
| 6. Students By Class
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        c.name AS class_name,
        COUNT(s.id) AS student_count
    FROM classes c
    LEFT JOIN students s
        ON s.class_id = c.id
        AND s.status = 'active'
    GROUP BY c.id, c.name
    ORDER BY c.name
");

$stmt->execute();

$classData =
    $stmt->fetchAll();


foreach ($classData as $row) {

    $dashboard['class_labels'][] =
        $row['class_name'];

    $dashboard['class_values'][] =
        (int) $row['student_count'];
}


/*
|--------------------------------------------------------------------------
| 7. Recent Payments
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        p.id,
        p.amount,
        p.payment_method,
        p.payment_date,
        s.name AS student_name,
        s.student_id
    FROM payments p

    INNER JOIN students s
        ON s.id = p.student_id

    WHERE p.status = 'success'

    ORDER BY p.payment_date DESC

    LIMIT 5
");

$stmt->execute();

$dashboard['recent_payments'] =
    $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| 8. Top Fee Defaulters
|--------------------------------------------------------------------------
|
| Students with the highest outstanding fee.
|
*/

$stmt = $pdo->prepare("
    SELECT
        s.id,
        s.student_id,
        s.name,

        COALESCE(SUM(f.amount), 0)
        -
        COALESCE(
            (
                SELECT SUM(p.amount)
                FROM payments p
                WHERE p.student_id = s.id
                AND p.status = 'success'
            ),
            0
        ) AS outstanding

    FROM students s

    INNER JOIN fees f
        ON f.student_id = s.id

    WHERE s.status = 'active'

    GROUP BY
        s.id,
        s.student_id,
        s.name

    HAVING outstanding > 0

    ORDER BY outstanding DESC

    LIMIT 5
");

$stmt->execute();

$dashboard['fee_defaulters'] =
    $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| 9. Latest Notices
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        id,
        title,
        notice_date,
        status
    FROM notices
    WHERE status = 'published'
    ORDER BY notice_date DESC
    LIMIT 5
");

$stmt->execute();

$dashboard['latest_notices'] =
    $stmt->fetchAll();


/*
|--------------------------------------------------------------------------
| 10. Students At Risk
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM ai_predictions
    WHERE prediction = 'At Risk'
");

$stmt->execute();

$dashboard['students_at_risk'] =
    (int) $stmt->fetchColumn();


/*
|--------------------------------------------------------------------------
| 11. Attendance Alerts
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT COUNT(*)
    FROM attendance_alerts
    WHERE status = 'active'
");

$stmt->execute();

$dashboard['attendance_alerts'] =
    (int) $stmt->fetchColumn();