<?php

require_once '../../config/config.php';

function require_student(): void
{
    if (
        !isset($_SESSION['user_id']) ||
        ($_SESSION['role'] ?? '') !== 'student'
    ) {
        header('Location: ../../login.php');
        exit;
    }
}

function current_student_id(): int
{
    global $pdo;

    $user_id = (int)($_SESSION['user_id'] ?? 0);

    if ($user_id <= 0) {
        return 0;
    }

    $stmt = $pdo->prepare("
        SELECT id
        FROM students
        WHERE user_id = :user_id
        LIMIT 1
    ");

    $stmt->execute([
        'user_id' => $user_id
    ]);

    return (int)$stmt->fetchColumn();
}

function current_student(): ?array
{
    global $pdo;

    $user_id = (int)($_SESSION['user_id'] ?? 0);

    if ($user_id <= 0) {
        return null;
    }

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

    return $student ?: null;
}