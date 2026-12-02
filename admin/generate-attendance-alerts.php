<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

require_once
    __DIR__ .
    '/../includes/attendance-functions.php';


try {

    /*
    |--------------------------------------------------------------------------
    | Get active students
    |--------------------------------------------------------------------------
    */

    $students =
        $pdo->query("
            SELECT
                id,
                name

            FROM students

            WHERE status = 'active'
        ")->fetchAll();


    foreach ($students as $student) {

        $studentId =
            (int) $student['id'];


        /*
        |--------------------------------------------------------------------------
        | Attendance
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            SELECT

                COUNT(ad.id)
                    AS total_classes,

                SUM(
                    CASE
                        WHEN ad.status IN
                            ('present', 'late')
                        THEN 1
                        ELSE 0
                    END
                ) AS attended

            FROM attendance_details ad

            INNER JOIN attendance a
                ON a.id = ad.attendance_id

            WHERE ad.student_id =
                :student_id
        ");

        $stmt->execute([
            ':student_id' =>
                $studentId
        ]);

        $data =
            $stmt->fetch();


        $total =
            (int) (
                $data['total_classes']
                ?? 0
            );

        $attended =
            (int) (
                $data['attended']
                ?? 0
            );


        if ($total <= 0) {
            continue;
        }


        $percentage =
            calculate_attendance_percentage(
                $total,
                $attended
            );


        $risk =
            attendance_risk_level(
                $percentage
            );


        /*
        |--------------------------------------------------------------------------
        | Normal = resolve existing alert
        |--------------------------------------------------------------------------
        */

        if ($risk === 'Normal') {

            $stmt = $pdo->prepare("
                UPDATE attendance_alerts

                SET status = 'resolved'

                WHERE student_id =
                    :student_id

                AND status = 'active'
            ");

            $stmt->execute([
                ':student_id' =>
                    $studentId
            ]);

            continue;
        }


        /*
        |--------------------------------------------------------------------------
        | Warning / High Risk
        |--------------------------------------------------------------------------
        */

        $message =
            $risk === 'High Risk'
                ? 'Attendance is below 60%. Immediate attention required.'
                : 'Attendance is below 75%. Please improve attendance.';


        /*
        |--------------------------------------------------------------------------
        | Avoid duplicate active alerts
        |--------------------------------------------------------------------------
        */

        $stmt = $pdo->prepare("
            SELECT id

            FROM attendance_alerts

            WHERE student_id =
                :student_id

            AND status = 'active'

            LIMIT 1
        ");

        $stmt->execute([
            ':student_id' =>
                $studentId
        ]);


        if ($stmt->fetch()) {

            /*
            | Update existing alert
            */

            $stmt = $pdo->prepare("
                UPDATE attendance_alerts

                SET
                    attendance_percentage =
                        :percentage,

                    risk_level =
                        :risk_level,

                    message =
                        :message

                WHERE student_id =
                    :student_id

                AND status = 'active'
            ");

            $stmt->execute([

                ':percentage' =>
                    $percentage,

                ':risk_level' =>
                    $risk,

                ':message' =>
                    $message,

                ':student_id' =>
                    $studentId

            ]);

        } else {

            /*
            | Create alert
            */

            $stmt = $pdo->prepare("
                INSERT INTO attendance_alerts
                (
                    student_id,
                    attendance_percentage,
                    risk_level,
                    message,
                    status
                )

                VALUES
                (
                    :student_id,
                    :percentage,
                    :risk_level,
                    :message,
                    'active'
                )
            ");

            $stmt->execute([

                ':student_id' =>
                    $studentId,

                ':percentage' =>
                    $percentage,

                ':risk_level' =>
                    $risk,

                ':message' =>
                    $message

            ]);

        }

    }


    $_SESSION['success'] =
        'Attendance alerts generated successfully.';

} catch (Throwable $e) {

    error_log(
        'Attendance alert error: ' .
        $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to generate attendance alerts.';
}


header(
    'Location: attendance-report.php'
);

exit;