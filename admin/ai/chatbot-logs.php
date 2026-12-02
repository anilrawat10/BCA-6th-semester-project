<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();


$stmt = $pdo->query("
    SELECT

        c.id,

        c.message,

        c.response,

        c.created_at,

        s.name AS student_name,

        s.student_id

    FROM chatbot_logs c

    INNER JOIN students s
        ON s.id = c.student_id

    ORDER BY
        c.created_at DESC

    LIMIT 200
");

$logs =
    $stmt->fetchAll();


$page_title =
    'Chatbot Logs';

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            AI Chatbot Logs
        </h2>

        <p class="text-muted">
            Recent student AI assistant interactions.
        </p>

    </div>


    <div class="card
                border-0
                shadow-sm
                rounded-4">

        <div class="card-body">

            <div class="table-responsive">

                <table class="
                    table
                    table-hover
                    align-middle
                ">

                    <thead>

                        <tr>

                            <th>Student</th>

                            <th>Question</th>

                            <th>AI Response</th>

                            <th>Date</th>

                        </tr>

                    </thead>


                    <tbody>

                    <?php foreach (
                        $logs
                        as $log
                    ): ?>

                        <tr>

                            <td>

                                <strong>

                                    <?= htmlspecialchars(
                                        $log[
                                            'student_name'
                                        ]
                                    ) ?>

                                </strong>

                                <br>

                                <small
                                    class="text-muted">

                                    <?= htmlspecialchars(
                                        $log[
                                            'student_id'
                                        ]
                                    ) ?>

                                </small>

                            </td>


                            <td>

                                <?= nl2br(
                                    htmlspecialchars(
                                        $log[
                                            'message'
                                        ]
                                    )
                                ) ?>

                            </td>


                            <td>

                                <?= nl2br(
                                    htmlspecialchars(
                                        $log[
                                            'response'
                                        ]
                                    )
                                ) ?>

                            </td>


                            <td>

                                <?= htmlspecialchars(
                                    $log[
                                        'created_at'
                                    ]
                                ) ?>

                            </td>

                        </tr>

                    <?php endforeach; ?>


                    <?php if (!$logs): ?>

                        <tr>

                            <td
                                colspan="4"
                                class="text-center
                                       text-muted
                                       py-5">

                                No chatbot interactions
                                found.

                            </td>

                        </tr>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>


<?php
require_once '../../includes/footer.php';
?>