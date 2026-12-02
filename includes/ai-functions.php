<?php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../api/ai.php';


/**
 * Calculate student's attendance percentage.
 */
function get_student_attendance_percentage(
    PDO $pdo,
    int $student_id
): float {

    /*
     * Adjust the status values here if your
     * attendance_details table uses different
     * values.
     */

    $stmt = $pdo->prepare("
        SELECT
            COUNT(*) AS total_classes,

            SUM(
                CASE
                    WHEN status = 'present'
                    THEN 1
                    ELSE 0
                END
            ) AS attended_classes

        FROM attendance_details

        WHERE student_id = :student_id
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $row = $stmt->fetch();

    if (!$row || (int)$row['total_classes'] === 0) {
        return 0;
    }

    return round(
        (
            (int)$row['attended_classes']
            /
            (int)$row['total_classes']
        ) * 100,
        2
    );
}


/**
 * Calculate assignment completion percentage.
 */
function get_assignment_percentage(
    PDO $pdo,
    int $student_id
): float {

    $stmt = $pdo->prepare("
        SELECT

            COUNT(*) AS total_assignments,

            SUM(
                CASE
                    WHEN s.id IS NOT NULL
                    THEN 1
                    ELSE 0
                END
            ) AS submitted_assignments

        FROM assignments a

        LEFT JOIN assignment_submissions s
            ON s.assignment_id = a.id
            AND s.student_id = :student_id

        WHERE a.status = 'published'
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $row = $stmt->fetch();

    if (!$row || (int)$row['total_assignments'] === 0) {
        return 0;
    }

    return round(
        (
            (int)$row['submitted_assignments']
            /
            (int)$row['total_assignments']
        ) * 100,
        2
    );
}


/**
 * Calculate current exam percentage.
 */
function get_student_exam_percentage(
    PDO $pdo,
    int $student_id
): float {

    $stmt = $pdo->prepare("
        SELECT

            COALESCE(
                SUM(m.marks_obtained),
                0
            ) AS obtained,

            COALESCE(
                SUM(m.max_marks),
                0
            ) AS maximum

        FROM marks m

        WHERE m.student_id = :student_id
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $row = $stmt->fetch();

    if (
        !$row ||
        (float)$row['maximum'] <= 0
    ) {
        return 0;
    }

    return round(
        (
            (float)$row['obtained']
            /
            (float)$row['maximum']
        ) * 100,
        2
    );
}


/**
 * Get previous result percentage.
 */
function get_previous_result_percentage(
    PDO $pdo,
    int $student_id
): float {

    $stmt = $pdo->prepare("
        SELECT percentage

        FROM results

        WHERE student_id = :student_id

        ORDER BY
            created_at DESC,
            id DESC

        LIMIT 1
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $value = $stmt->fetchColumn();

    return $value !== false
        ? (float)$value
        : 0;
}

/**
 * Request performance prediction from
 * the Python AI service.
 */
function predict_student_performance(
    PDO $pdo,
    int $student_id
): array {

    $attendance =
        get_student_attendance_percentage(
            $pdo,
            $student_id
        );

    $assignment =
        get_assignment_percentage(
            $pdo,
            $student_id
        );

    $exam =
        get_student_exam_percentage(
            $pdo,
            $student_id
        );

    $previous_result =
        get_previous_result_percentage(
            $pdo,
            $student_id
        );


    $response = call_ai_service(
        AI_PREDICT_ENDPOINT,
        [
            'attendance' =>
                $attendance,

            'assignment' =>
                $assignment,

            'exam' =>
                $exam,

            'previous_result' =>
                $previous_result
        ]
    );


    if (
        empty($response['success'])
        ||
        empty($response['data'])
    ) {

        throw new RuntimeException(
            'Unable to obtain AI prediction.'
        );
    }


    $result = $response['data'];


    /*
     * Store prediction in MySQL.
     */

    $stmt = $pdo->prepare("
        INSERT INTO ai_predictions (

            student_id,

            attendance_percentage,

            assignment_percentage,

            exam_percentage,

            previous_result,

            performance_score,

            prediction,

            model_used,

            prediction_date

        )
        VALUES (

            :student_id,

            :attendance,

            :assignment,

            :exam,

            :previous_result,

            :score,

            :prediction,

            :model_used,

            NOW()

        )
    ");


    $stmt->execute([

        'student_id' =>
            $student_id,

        'attendance' =>
            $attendance,

        'assignment' =>
            $assignment,

        'exam' =>
            $exam,

        'previous_result' =>
            $previous_result,

        'score' =>
            (float)$result['score'],

        'prediction' =>
            $result['prediction'],

        'model_used' =>
            !empty($result['model_used'])
                ? 1
                : 0
    ]);


    return [

        'attendance' =>
            $attendance,

        'assignment' =>
            $assignment,

        'exam' =>
            $exam,

        'previous_result' =>
            $previous_result,

        'score' =>
            (float)$result['score'],

        'prediction' =>
            $result['prediction'],

        'model_used' =>
            !empty($result['model_used'])

    ];
}

/**
 * Get student's latest AI prediction.
 */
function get_latest_ai_prediction(
    PDO $pdo,
    int $student_id
): ?array {

    $stmt = $pdo->prepare("
        SELECT *

        FROM ai_predictions

        WHERE student_id = :student_id

        ORDER BY
            prediction_date DESC,
            id DESC

        LIMIT 1
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);

    $result = $stmt->fetch();

    return $result ?: null;
}

function generate_student_ai_recommendations(
    PDO $pdo,
    int $student_id
): array {

    $attendance =
        get_student_attendance_percentage(
            $pdo,
            $student_id
        );

    $assignment =
        get_assignment_percentage(
            $pdo,
            $student_id
        );

    $exam =
        get_student_exam_percentage(
            $pdo,
            $student_id
        );

    $previous =
        get_previous_result_percentage(
            $pdo,
            $student_id
        );


    $response = call_ai_service(

        AI_RECOMMEND_ENDPOINT,

        [
            'attendance' =>
                $attendance,

            'assignment' =>
                $assignment,

            'exam' =>
                $exam,

            'previous_result' =>
                $previous
        ]
    );


    if (
        empty($response['success'])
        ||
        empty($response['data'])
    ) {

        throw new RuntimeException(
            'AI recommendation failed.'
        );
    }


    return $response['data'];
}

/**
 * Generate and store AI recommendations.
 */
function generate_student_ai_recommendations(
    PDO $pdo,
    int $student_id
): array {

    $attendance =
        get_student_attendance_percentage(
            $pdo,
            $student_id
        );

    $assignment =
        get_assignment_percentage(
            $pdo,
            $student_id
        );

    $exam =
        get_student_exam_percentage(
            $pdo,
            $student_id
        );

    $previous =
        get_previous_result_percentage(
            $pdo,
            $student_id
        );


    $response = call_ai_service(

        AI_RECOMMEND_ENDPOINT,

        [

            'attendance' =>
                $attendance,

            'assignment' =>
                $assignment,

            'exam' =>
                $exam,

            'previous_result' =>
                $previous

        ]

    );


    if (
        empty($response['success'])
        ||
        empty($response['data'])
    ) {

        throw new RuntimeException(
            'AI recommendation service failed.'
        );
    }


    $recommendations =
        $response['data']['recommendations']
        ?? [];


    /*
     * Store the newly generated
     * recommendations.
     */

    $stmt = $pdo->prepare("
        INSERT INTO ai_recommendations (

            student_id,

            recommendation_type,

            priority,

            title,

            recommendation,

            attendance_percentage,

            assignment_percentage,

            exam_percentage

        )
        VALUES (

            :student_id,

            :type,

            :priority,

            :title,

            :recommendation,

            :attendance,

            :assignment,

            :exam

        )
    ");


    foreach (
        $recommendations
        as $recommendation
    ) {

        $stmt->execute([

            'student_id' =>
                $student_id,

            'type' =>
                $recommendation['type']
                ?? 'general',

            'priority' =>
                $recommendation['priority']
                ?? 'low',

            'title' =>
                $recommendation['title']
                ?? 'AI Recommendation',

            'recommendation' =>
                $recommendation['message']
                ?? '',

            'attendance' =>
                $attendance,

            'assignment' =>
                $assignment,

            'exam' =>
                $exam

        ]);
    }


    return $recommendations;
}

/**
 * Create or update attendance risk alert.
 */
function update_attendance_alert(
    PDO $pdo,
    int $student_id
): array {

    $attendance =
        get_student_attendance_percentage(
            $pdo,
            $student_id
        );


    if ($attendance >= 75) {

        $risk = 'normal';

        $message =
            'Attendance is within the recommended range.';

    } elseif ($attendance >= 60) {

        $risk = 'warning';

        $message =
            'Attendance is below 75%. '
            . 'Regular attendance is recommended.';

    } else {

        $risk = 'high';

        $message =
            'Attendance is below 60%. '
            . 'Immediate improvement is recommended.';
    }


    /*
     * Resolve previous active alerts.
     */

    $stmt = $pdo->prepare("
        UPDATE attendance_alerts

        SET
            status = 'resolved',
            updated_at = NOW()

        WHERE student_id = :student_id

        AND status = 'active'
    ");

    $stmt->execute([
        'student_id' => $student_id
    ]);


    /*
     * Only create an active alert when
     * attendance requires attention.
     */

    if ($risk !== 'normal') {

        $stmt = $pdo->prepare("
            INSERT INTO attendance_alerts (

                student_id,

                attendance_percentage,

                risk_level,

                message,

                status

            )
            VALUES (

                :student_id,

                :attendance,

                :risk,

                :message,

                'active'

            )
        ");

        $stmt->execute([

            'student_id' =>
                $student_id,

            'attendance' =>
                $attendance,

            'risk' =>
                $risk,

            'message' =>
                $message

        ]);
    }


    return [

        'attendance' =>
            $attendance,

        'risk_level' =>
            $risk,

        'message' =>
            $message

    ];
}