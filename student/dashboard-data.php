<?php

require_once '../config/config.php';

if (
    !isset($_SESSION['user_id']) ||
    ($_SESSION['role'] ?? '') !== 'student'
) {
    header('Location: ../login.php');
    exit;
}

$user_id = (int) $_SESSION['user_id'];


/*
|--------------------------------------------------------------------------
| Find Logged-in Student
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        s.*,
        c.name AS class_name
    FROM students s
    LEFT JOIN classes c
        ON c.id = s.class_id
    WHERE s.user_id = :user_id
    LIMIT 1
");

$stmt->execute([
    'user_id' => $user_id
]);

$student = $stmt->fetch();


if (!$student) {

    $_SESSION['error'] =
        'Student profile not found.';

    header('Location: ../logout.php');

    exit;
}


$student_id = (int) $student['id'];

$class_id = (int) ($student['class_id'] ?? 0);


/*
|--------------------------------------------------------------------------
| Dashboard Data
|--------------------------------------------------------------------------
*/

$dashboard = [

    'student' => $student,

    'attendance_percentage' => 0,

    'total_classes' => 0,

    'attended_classes' => 0,

    'pending_fees' => 0,

    'upcoming_exams_count' => 0,

    'pending_assignments_count' => 0,

    'unread_messages' => 0,

    'upcoming_exams' => [],

    'recent_results' => [],

    'latest_notices' => [],

    'today_routine' => [],

    'assignments' => [],

    'attendance_history' => [],

    'ai_insights' => []

];


/*
|--------------------------------------------------------------------------
| Attendance
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) AS total_classes,
            COALESCE(
                SUM(
                    CASE
                        WHEN ad.status = 'present'
                        THEN 1
                        ELSE 0
                    END
                ),
                0
            ) AS attended_classes
        FROM attendance_details ad
        INNER JOIN attendance a
            ON a.id = ad.attendance_id
        WHERE ad.student_id = :student_id
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $attendance = $stmt->fetch();


    $total_classes =
        (int) ($attendance['total_classes'] ?? 0);

    $attended_classes =
        (int) ($attendance['attended_classes'] ?? 0);


    $dashboard['total_classes'] =
        $total_classes;

    $dashboard['attended_classes'] =
        $attended_classes;


    if ($total_classes > 0) {

        $dashboard['attendance_percentage'] =
            round(
                ($attended_classes / $total_classes) * 100,
                2
            );
    }

} catch (Throwable $e) {

    error_log(
        'Student attendance dashboard error: ' .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Pending Fees
|--------------------------------------------------------------------------
*/

try {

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
            ) AS pending
        FROM fees f
        WHERE f.student_id = :student_id
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $dashboard['pending_fees'] =
        max(
            0,
            (float) $stmt->fetchColumn()
        );

} catch (Throwable $e) {

    error_log(
        'Student fee dashboard error: ' .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Upcoming Exams
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            es.id,
            e.name AS exam_name,
            s.name AS subject_name,
            es.exam_date,
            es.start_time,
            es.end_time,
            es.room
        FROM exam_schedule es

        INNER JOIN exams e
            ON e.id = es.exam_id

        INNER JOIN subjects s
            ON s.id = es.subject_id

        WHERE es.class_id = :class_id

          AND e.status IN ('published', 'completed')

          AND es.exam_date >= CURDATE()

        ORDER BY
            es.exam_date ASC,
            es.start_time ASC

        LIMIT 5
    ");

    $stmt->execute([
        'class_id' => $class_id
    ]);

    $dashboard['upcoming_exams'] =
        $stmt->fetchAll();

    $dashboard['upcoming_exams_count'] =
        count($dashboard['upcoming_exams']);

} catch (Throwable $e) {

    error_log(
        'Upcoming exam dashboard error: ' .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Pending Assignments
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            a.id,
            a.title,
            a.due_date,
            s.name AS subject_name
        FROM assignments a

        INNER JOIN subjects s
            ON s.id = a.subject_id

        LEFT JOIN assignment_submissions sub
            ON sub.assignment_id = a.id
           AND sub.student_id = :student_id

        WHERE a.class_id = :class_id

          AND a.due_date >= CURDATE()

          AND sub.id IS NULL

        ORDER BY a.due_date ASC

        LIMIT 5
    ");

    $stmt->execute([
        'student_id' => $student_id,
        'class_id' => $class_id
    ]);

    $dashboard['assignments'] =
        $stmt->fetchAll();

    $dashboard['pending_assignments_count'] =
        count($dashboard['assignments']);

} catch (Throwable $e) {

    error_log(
        'Assignment dashboard error: ' .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Recent Results
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            r.*,
            e.name AS exam_name
        FROM results r

        INNER JOIN exams e
            ON e.id = r.exam_id

        WHERE r.student_id = :student_id

        ORDER BY r.updated_at DESC

        LIMIT 5
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $dashboard['recent_results'] =
        $stmt->fetchAll();

} catch (Throwable $e) {

    error_log(
        'Result dashboard error: ' .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Latest Notices
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            id,
            title,
            publish_date
        FROM notices

        WHERE status = 'published'

          AND audience IN ('all', 'students')

          AND publish_date <= CURDATE()

          AND (
              expiry_date IS NULL
              OR expiry_date >= CURDATE()
          )

        ORDER BY
            publish_date DESC,
            id DESC

        LIMIT 5
    ");

    $stmt->execute();

    $dashboard['latest_notices'] =
        $stmt->fetchAll();

} catch (Throwable $e) {

    error_log(
        'Notice dashboard error: ' .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Unread Messages
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT COUNT(*)
        FROM messages
        WHERE receiver_id = :user_id
          AND is_read = 0
    ");

    $stmt->execute([
        'user_id' => $user_id
    ]);

    $dashboard['unread_messages'] =
        (int) $stmt->fetchColumn();

} catch (Throwable $e) {

    error_log(
        'Message dashboard error: ' .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Attendance History
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            a.attendance_date,
            COUNT(ad.id) AS total_students,
            SUM(
                CASE
                    WHEN ad.status = 'present'
                    THEN 1
                    ELSE 0
                END
            ) AS present
        FROM attendance a

        INNER JOIN attendance_details ad
            ON ad.attendance_id = a.id

        WHERE ad.student_id = :student_id

        GROUP BY a.attendance_date

        ORDER BY a.attendance_date DESC

        LIMIT 7
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $dashboard['attendance_history'] =
        array_reverse(
            $stmt->fetchAll()
        );

} catch (Throwable $e) {

    error_log(
        'Attendance history error: ' .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Today's Routine
|--------------------------------------------------------------------------
|
| This section assumes your Phase 9 routine implementation uses a
| routine table. If you named that table differently, change the query.
|--------------------------------------------------------------------------
*/

try {

    $today_number = (int) date('N');

    $stmt = $pdo->prepare("
        SELECT
            r.*,
            s.name AS subject_name
        FROM class_routine r

        INNER JOIN subjects s
            ON s.id = r.subject_id

        WHERE r.class_id = :class_id
          AND r.day_number = :day_number

        ORDER BY r.start_time ASC
    ");

    $stmt->execute([
        'class_id' => $class_id,
        'day_number' => $today_number
    ]);

    $dashboard['today_routine'] =
        $stmt->fetchAll();

} catch (Throwable $e) {

    /*
     * Routine table may not exist yet.
     * Keep dashboard functional.
     */
    $dashboard['today_routine'] = [];
}


/*
|--------------------------------------------------------------------------
| AI Insights
|--------------------------------------------------------------------------
*/

try {

    $stmt = $pdo->prepare("
        SELECT
            prediction,
            confidence,
            created_at
        FROM ai_predictions
        WHERE student_id = :student_id
        ORDER BY created_at DESC
        LIMIT 1
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $prediction = $stmt->fetch();


    if ($prediction) {

        $dashboard['ai_insights'][] = [

            'title' =>
                'Performance Prediction',

            'value' =>
                $prediction['prediction'],

            'description' =>
                'Latest AI-assisted performance prediction.'

        ];
    }

} catch (Throwable $e) {

    error_log(
        'AI dashboard error: ' .
        $e->getMessage()
    );
}


/*
|--------------------------------------------------------------------------
| Attendance AI Insight
|--------------------------------------------------------------------------
*/

$attendance_percentage =
    (float) $dashboard['attendance_percentage'];


if ($attendance_percentage < 60) {

    $dashboard['ai_insights'][] = [

        'title' =>
            'Attendance Risk',

        'value' =>
            'High Risk',

        'description' =>
            'Your attendance is below 60%.'

    ];

} elseif ($attendance_percentage < 75) {

    $dashboard['ai_insights'][] = [

        'title' =>
            'Attendance Warning',

        'value' =>
            'Warning',

        'description' =>
            'Try to improve your attendance above 75%.'

    ];

} else {

    $dashboard['ai_insights'][] = [

        'title' =>
            'Attendance',

        'value' =>
            'Normal',

        'description' =>
            'Your attendance is currently at a normal level.'

    ];
}