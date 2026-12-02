<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();


$stmt = $pdo->query("
    SELECT
        u.id,
        u.email,
        s.name,
        s.student_id
    FROM users u
    INNER JOIN students s
        ON s.user_id = u.id
    WHERE u.role = 'student'
      AND s.status = 'active'
    ORDER BY s.name
");

$students = $stmt->fetchAll();


$stmt = $pdo->query("
    SELECT
        m.*,
        sender.email AS sender_email,
        receiver.email AS receiver_email,
        s.name AS student_name
    FROM messages m

    INNER JOIN users sender
        ON sender.id = m.sender_id

    INNER JOIN users receiver
        ON receiver.id = m.receiver_id

    LEFT JOIN students s
        ON s.user_id = receiver.id

    ORDER BY m.created_at DESC
    LIMIT 100
");

$messages = $stmt->fetchAll();


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <h2 class="fw-bold mb-1">

        <i class="fa-solid fa-envelope"></i>

        Messages

    </h2>

    <p class="text-muted mb-4">
        Send messages to students.
    </p>


    <?php if (function_exists('display_alerts')): ?>

        <?php display_alerts(); ?>

    <?php endif; ?>


    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">
                Send Message
            </h5>

        </div>

        <div class="card-body">

            <form method="POST"
                  action="message-save.php">

                <?= csrf_field(); ?>


                <div class="mb-3">

                    <label class="form-label">
                        Student
                    </label>

                    <select name="receiver_id"
                            class="form-select"
                            required>

                        <option value="">
                            Select Student
                        </option>

                        <?php foreach ($students as $student): ?>

                            <option value="<?= (int)$student['id']; ?>">

                                <?= htmlspecialchars(
                                    $student['name']
                                ); ?>

                                -
                                <?= htmlspecialchars(
                                    $student['student_id']
                                ); ?>

                            </option>

                        <?php endforeach; ?>

                    </select>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Subject
                    </label>

                    <input type="text"
                           name="subject"
                           class="form-control"
                           maxlength="200"
                           required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Message
                    </label>

                    <textarea name="message"
                              class="form-control"
                              rows="5"
                              required></textarea>

                </div>


                <button class="btn btn-success">

                    <i class="fa-solid fa-paper-plane"></i>

                    Send Message

                </button>

            </form>

        </div>

    </div>


    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0">
                Sent Messages
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>

                        <tr>

                            <th>Student</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Read</th>
                            <th>Date</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach ($messages as $message): ?>

                        <tr>

                            <td>

                                <?= htmlspecialchars(
                                    $message['student_name']
                                    ?? $message['receiver_email']
                                ); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    $message['subject']
                                ); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    mb_strimwidth(
                                        $message['message'],
                                        0,
                                        80,
                                        '...'
                                    )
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

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

</div>

<?php require_once '../../includes/footer.php'; ?>