<?php

require_once '../config/config.php';

if (function_exists('require_student')) {
    require_student();
} else {
    if (
        !isset($_SESSION['user_id']) ||
        ($_SESSION['role'] ?? '') !== 'student'
    ) {
        header('Location: ../login.php');
        exit;
    }
}


$user_id = (int)$_SESSION['user_id'];


/*
|--------------------------------------------------------------------------
| Mark selected message as read
|--------------------------------------------------------------------------
*/

$message_id = filter_input(
    INPUT_GET,
    'read',
    FILTER_VALIDATE_INT
);

if ($message_id) {

    $stmt = $pdo->prepare("
        UPDATE messages
        SET
            is_read = 1,
            read_at = NOW()
        WHERE id = :id
          AND receiver_id = :receiver_id
    ");

    $stmt->execute([

        'id' => $message_id,

        'receiver_id' => $user_id

    ]);
}


/*
|--------------------------------------------------------------------------
| Get Messages
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        m.*,
        u.email AS sender_email
    FROM messages m
    LEFT JOIN users u
        ON u.id = m.sender_id
    WHERE m.receiver_id = :receiver_id
    ORDER BY m.created_at DESC
");

$stmt->execute([
    'receiver_id' => $user_id
]);

$messages = $stmt->fetchAll();


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <h2 class="fw-bold">

        <i class="fa-solid fa-envelope"></i>

        My Messages

    </h2>

    <p class="text-muted">
        Messages sent to your account.
    </p>


    <div class="card shadow-sm">

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>

                        <tr>

                            <th>Subject</th>
                            <th>From</th>
                            <th>Status</th>
                            <th>Date</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if (!$messages): ?>

                        <tr>

                            <td colspan="5"
                                class="text-center py-4">

                                No messages found.

                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($messages as $message): ?>

                            <tr
                                class="<?= !$message['is_read']
                                    ? 'table-light fw-semibold'
                                    : ''; ?>">

                                <td>

                                    <?= htmlspecialchars(
                                        $message['subject']
                                    ); ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $message['sender_email']
                                        ?? 'Admin'
                                    ); ?>

                                </td>

                                <td>

                                    <?php if ($message['is_read']): ?>

                                        <span class="badge bg-success">

                                            Read

                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-warning text-dark">

                                            Unread

                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td>

                                    <?= htmlspecialchars(
                                        $message['created_at']
                                    ); ?>

                                </td>

                                <td>

                                    <?php if (!$message['is_read']): ?>

                                        <a href="messages.php?read=<?= (int)$message['id']; ?>"
                                           class="btn btn-sm btn-primary">

                                            Mark Read

                                        </a>

                                    <?php else: ?>

                                        <span class="text-success">

                                            <i class="fa-solid fa-check"></i>

                                        </span>

                                    <?php endif; ?>

                                </td>

                            </tr>

                            <tr>

                                <td colspan="5">

                                    <div class="text-muted">

                                        <?= nl2br(
                                            htmlspecialchars(
                                                $message['message']
                                            )
                                        ); ?>

                                    </div>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>