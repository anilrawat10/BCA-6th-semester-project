<?php

require_once __DIR__ . '/../config/config.php';

header('Content-Type: application/json; charset=utf-8');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    !isset($_SESSION['user_id']) ||
    !isset($_SESSION['role'])
) {
    http_response_code(401);

    echo json_encode([
        'success' => false,
        'message' => 'Authentication required.'
    ]);

    exit;
}

$role = $_SESSION['role'];

if ($role === 'student') {

    $student_id =
        (int)($_SESSION['student_id'] ?? 0);

    if ($student_id <= 0) {

        http_response_code(403);

        echo json_encode([
            'success' => false,
            'message' => 'Student account is not linked.'
        ]);

        exit;
    }

} elseif ($role === 'admin') {

    $student_id =
        (int)($_GET['student_id'] ?? 0);

    if ($student_id <= 0) {

        echo json_encode([
            'success' => false,
            'message' => 'Student ID is required.'
        ]);

        exit;
    }

} else {

    http_response_code(403);

    echo json_encode([
        'success' => false,
        'message' => 'Access denied.'
    ]);

    exit;
}

$exam_id = (int)($_GET['exam_id'] ?? 0);

try {

    $stmt = $pdo->prepare("
        SELECT
            r.id,
            r.exam_id,
            r.student_id,
            e.name AS exam_name,
            e.academic_session,
            r.total_marks,
            r.obtained_marks,
            r.percentage,
            r.grade,
            r.result_status
        FROM results r

        INNER JOIN exams e
            ON e.id = r.exam_id

        WHERE r.student_id = :student_id
          AND (
              :exam_id = 0
              OR r.exam_id = :exam_id
          )

        ORDER BY r.id DESC
    ");

    $stmt->execute([
        'student_id' => $student_id,
        'exam_id' => $exam_id
    ]);

    echo json_encode([
        'success' => true,
        'data' => $stmt->fetchAll()
    ]);

} catch (Throwable $e) {

    error_log(
        'Results API error: ' .
        $e->getMessage()
    );

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to retrieve results.'
    ]);
}