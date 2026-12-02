<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();


if ($_SERVER['REQUEST_METHOD'] !== 'POST') {

    header('Location: attendance.php');
    exit;
}


if (!verify_csrf_token(
    $_POST['csrf_token'] ?? ''
)) {

    $_SESSION['error'] =
        'Invalid security token.';

    header('Location: attendance.php');
    exit;
}


$classId =
    (int) ($_POST['class_id'] ?? 0);

$subjectId =
    (int) ($_POST['subject_id'] ?? 0);

$attendanceDate =
    $_POST['attendance_date']
    ?? '';

$statuses =
    $_POST['status']
    ?? [];


if (
    $classId <= 0 ||
    $subjectId <= 0 ||
    empty($attendanceDate) ||
    !is_array($statuses)
) {

    $_SESSION['error'] =
        'Invalid attendance data.';

    header('Location: attendance.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Validate date
|--------------------------------------------------------------------------
*/

$dateObject =
    DateTime::createFromFormat(
        'Y-m-d',
        $attendanceDate
    );


if (
    !$dateObject
    ||
    $dateObject->format('Y-m-d')
        !== $attendanceDate
) {

    $_SESSION['error'] =
        'Invalid attendance date.';

    header('Location: attendance.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Validate class
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT id

    FROM classes

    WHERE id = :id

    AND status = 'active'

    LIMIT 1
");

$stmt->execute([
    ':id' => $classId
]);


if (!$stmt->fetch()) {

    $_SESSION['error'] =
        'Invalid class.';

    header('Location: attendance.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Validate subject
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT id

    FROM subjects

    WHERE id = :id

    AND status = 'active'

    LIMIT 1
");

$stmt->execute([
    ':id' => $subjectId
]);


if (!$stmt->fetch()) {

    $_SESSION['error'] =
        'Invalid subject.';

    header('Location: attendance.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Allowed statuses
|--------------------------------------------------------------------------
*/

$allowedStatuses = [

    'present',
    'absent',
    'late',
    'leave'

];


try {

    $pdo->beginTransaction();


    /*
    |--------------------------------------------------------------------------
    | Prevent duplicate attendance session
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        SELECT id

        FROM attendance

        WHERE class_id = :class_id

        AND subject_id = :subject_id

        AND attendance_date =
            :attendance_date

        AND (
            period = ''
            OR period IS NULL
        )

        LIMIT 1
    ");

    $stmt->execute([

        ':class_id' =>
            $classId,

        ':subject_id' =>
            $subjectId,

        ':attendance_date' =>
            $attendanceDate

    ]);


    $existingAttendance =
        $stmt->fetch();


    if ($existingAttendance) {

        $attendanceId =
            (int) $existingAttendance['id'];


        /*
        |--------------------------------------------------------------------------
        | Remove old details
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            DELETE FROM attendance_details

            WHERE attendance_id =
                :attendance_id
        ");

        $stmt->execute([
            ':attendance_id' =>
                $attendanceId
        ]);


        /*
        |--------------------------------------------------------------------------
        | Update session
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            UPDATE attendance

            SET created_by = :created_by

            WHERE id = :id
        ");

        $stmt->execute([

            ':created_by' =>
                $_SESSION['user_id']
                ?? null,

            ':id' =>
                $attendanceId
        ]);

    } else {


        /*
        |--------------------------------------------------------------------------
        | Create attendance session
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            INSERT INTO attendance
            (
                class_id,
                subject_id,
                attendance_date,
                period,
                created_by
            )

            VALUES
            (
                :class_id,
                :subject_id,
                :attendance_date,
                '',
                :created_by
            )
        ");

        $stmt->execute([

            ':class_id' =>
                $classId,

            ':subject_id' =>
                $subjectId,

            ':attendance_date' =>
                $attendanceDate,

            ':created_by' =>
                $_SESSION['user_id']
                ?? null

        ]);


        $attendanceId =
            (int) $pdo->lastInsertId();

    }


    /*
    |--------------------------------------------------------------------------
    | Get students belonging to this class
    |--------------------------------------------------------------------------
    */

    $stmt = $pdo->prepare("
        SELECT id

        FROM students

        WHERE class_id = :class_id

        AND status = 'active'
    ");

    $stmt->execute([
        ':class_id' =>
            $classId
    ]);

    $classStudents =
        $stmt->fetchAll(
            PDO::FETCH_COLUMN
        );


    /*
    |--------------------------------------------------------------------------
    | Insert attendance details
    |--------------------------------------------------------------------------
    */

    $insert = $pdo->prepare("
        INSERT INTO attendance_details
        (
            attendance_id,
            student_id,
            status
        )

        VALUES
        (
            :attendance_id,
            :student_id,
            :status
        )
    ");


    foreach (
        $classStudents
        as $studentId
    ) {

        $studentId =
            (int) $studentId;


        $status =
            $statuses[$studentId]
            ?? 'absent';


        if (
            !in_array(
                $status,
                $allowedStatuses,
                true
            )
        ) {

            throw new RuntimeException(
                'Invalid attendance status.'
            );
        }


        $insert->execute([

            ':attendance_id' =>
                $attendanceId,

            ':student_id' =>
                $studentId,

            ':status' =>
                $status

        ]);

    }


    $pdo->commit();


    $_SESSION['success'] =
        'Attendance saved successfully.';


    header(
        'Location: attendance-report.php'
    );

    exit;


} catch (Throwable $e) {

    if ($pdo->inTransaction()) {

        $pdo->rollBack();

    }


    error_log(
        'Attendance save error: ' .
        $e->getMessage()
    );


    $_SESSION['error'] =
        'Unable to save attendance.';

    header(
        'Location: attendance.php'
    );

    exit;
}