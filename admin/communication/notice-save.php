<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: notices.php');
    exit;
}

if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

    $_SESSION['error'] = 'Invalid security token.';

    header('Location: notices.php');

    exit;
}


$id = filter_input(
    INPUT_POST,
    'id',
    FILTER_VALIDATE_INT
);

$title = trim($_POST['title'] ?? '');

$content = trim($_POST['content'] ?? '');

$audience = $_POST['audience'] ?? 'all';

$publish_date = $_POST['publish_date'] ?? '';

$expiry_date = $_POST['expiry_date'] ?? '';

$status = $_POST['status'] ?? 'draft';


if ($title === '' || $content === '') {

    $_SESSION['error'] =
        'Title and content are required.';

    header('Location: notices.php');

    exit;
}


if (!in_array(
    $audience,
    ['all', 'students', 'admin'],
    true
)) {

    $_SESSION['error'] =
        'Invalid audience.';

    header('Location: notices.php');

    exit;
}


if (!in_array(
    $status,
    ['draft', 'published'],
    true
)) {

    $_SESSION['error'] =
        'Invalid notice status.';

    header('Location: notices.php');

    exit;
}


$publish = DateTime::createFromFormat(
    'Y-m-d',
    $publish_date
);

if (
    !$publish ||
    $publish->format('Y-m-d') !== $publish_date
) {

    $_SESSION['error'] =
        'Invalid publish date.';

    header('Location: notices.php');

    exit;
}


if ($expiry_date !== '') {

    $expiry = DateTime::createFromFormat(
        'Y-m-d',
        $expiry_date
    );

    if (
        !$expiry ||
        $expiry->format('Y-m-d') !== $expiry_date
    ) {

        $_SESSION['error'] =
            'Invalid expiry date.';

        header('Location: notices.php');

        exit;
    }

    if ($expiry_date < $publish_date) {

        $_SESSION['error'] =
            'Expiry date cannot be before publish date.';

        header('Location: notices.php');

        exit;
    }

} else {

    $expiry_date = null;
}


try {

    if ($id) {

        $stmt = $pdo->prepare("
            UPDATE notices
            SET
                title = :title,
                content = :content,
                audience = :audience,
                publish_date = :publish_date,
                expiry_date = :expiry_date,
                status = :status
            WHERE id = :id
        ");

        $stmt->execute([

            'title' => $title,

            'content' => $content,

            'audience' => $audience,

            'publish_date' => $publish_date,

            'expiry_date' => $expiry_date,

            'status' => $status,

            'id' => $id

        ]);

        $_SESSION['success'] =
            'Notice updated successfully.';

    } else {

        $stmt = $pdo->prepare("
            INSERT INTO notices
            (
                title,
                content,
                audience,
                publish_date,
                expiry_date,
                status,
                created_by
            )
            VALUES
            (
                :title,
                :content,
                :audience,
                :publish_date,
                :expiry_date,
                :status,
                :created_by
            )
        ");

        $stmt->execute([

            'title' => $title,

            'content' => $content,

            'audience' => $audience,

            'publish_date' => $publish_date,

            'expiry_date' => $expiry_date,

            'status' => $status,

            'created_by' =>
                $_SESSION['user_id'] ?? null

        ]);

        $_SESSION['success'] =
            'Notice created successfully.';
    }

} catch (Throwable $e) {

    error_log(
        'Notice save error: ' .
        $e->getMessage()
    );

    $_SESSION['error'] =
        'Unable to save notice.';
}


header('Location: notices.php');

exit;