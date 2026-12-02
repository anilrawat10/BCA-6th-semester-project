<?php

require_once '../config/config.php';
require_once '../includes/ai-functions.php';
require_once 'includes/auth.php';

require_student();

$student =
    current_student();

$student_id =
    (int)$student['id'];


/*
 * Load recent conversation.
 */
$stmt = $pdo->prepare("
    SELECT
        message,
        response,
        created_at

    FROM chatbot_logs

    WHERE student_id = :student_id

    ORDER BY
        created_at DESC,
        id DESC

    LIMIT 20
");

$stmt->execute([
    'student_id' =>
        $student_id
]);

$chat_logs =
    array_reverse(
        $stmt->fetchAll()
    );


$page_title =
    'AI Student Assistant';

require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';
?>

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">

            <i class="
                fa-solid
                fa-robot
                me-2
            "></i>

            AI Student Assistant

        </h2>

        <p class="text-muted">

            Ask questions about your
            Gyan Kendra academic information.

        </p>

    </div>


    <div class="row justify-content-center">

        <div class="col-lg-9">

            <div class="card
                        border-0
                        shadow-sm
                        rounded-4">

                <div class="card-body">

                    <!-- Chat history -->

                    <div
                        id="chatMessages"
                        class="mb-4"
                        style="
                            max-height: 500px;
                            overflow-y: auto;
                        "
                    >

                        <?php if (!$chat_logs): ?>

                            <div class="
                                text-center
                                text-muted
                                py-5
                            ">

                                <i class="
                                    fa-solid
                                    fa-robot
                                    fa-3x
                                    mb-3
                                "></i>

                                <h5>
                                    Hello,
                                    <?= htmlspecialchars(
                                        $student['name']
                                    ) ?>!
                                </h5>

                                <p>
                                    Ask me about
                                    attendance, fees,
                                    results, assignments,
                                    or performance.
                                </p>

                            </div>

                        <?php endif; ?>


                        <?php foreach (
                            $chat_logs
                            as $chat
                        ): ?>

                            <!-- User -->

                            <div class="
                                d-flex
                                justify-content-end
                                mb-3
                            ">

                                <div class="
                                    bg-primary
                                    text-white
                                    rounded-4
                                    p-3
                                    chat-user-message
                                ">

                                    <?= nl2br(
                                        htmlspecialchars(
                                            $chat['message']
                                        )
                                    ) ?>

                                </div>

                            </div>


                            <!-- AI -->

                            <div class="
                                d-flex
                                justify-content-start
                                mb-4
                            ">

                                <div class="
                                    bg-light
                                    border
                                    rounded-4
                                    p-3
                                    chat-ai-message
                                ">

                                    <div class="
                                        fw-bold
                                        mb-1
                                    ">

                                        <i class="
                                            fa-solid
                                            fa-robot
                                            me-1
                                        "></i>

                                        Gyan Kendra AI

                                    </div>

                                    <?= nl2br(
                                        htmlspecialchars(
                                            $chat['response']
                                        )
                                    ) ?>

                                </div>

                            </div>

                        <?php endforeach; ?>

                    </div>


                    <!-- Question Form -->

                    <form
                        method="POST"
                        action="chatbot-send.php"
                    >

                        <?= csrf_field(); ?>


                        <div class="input-group">

                            <input
                                type="text"
                                name="message"
                                class="form-control"
                                placeholder="Ask a question..."
                                maxlength="1000"
                                required
                            >

                            <button
                                type="submit"
                                class="btn btn-primary"
                            >

                                <i class="
                                    fa-solid
                                    fa-paper-plane
                                "></i>

                                Send

                            </button>

                        </div>

                    </form>


                    <!-- Suggested questions -->

                    <div class="mt-3">

                        <small
                            class="text-muted">

                            Try asking:

                        </small>

                        <div class="
                            d-flex
                            flex-wrap
                            gap-2
                            mt-2
                        ">

                            <span class="
                                badge
                                text-bg-light
                            ">
                                What is my attendance?
                            </span>

                            <span class="
                                badge
                                text-bg-light
                            ">
                                How much fee is pending?
                            </span>

                            <span class="
                                badge
                                text-bg-light
                            ">
                                What was my latest result?
                            </span>

                            <span class="
                                badge
                                text-bg-light
                            ">
                                How am I performing?
                            </span>

                        </div>

                    </div>

                </div>

            </div>


            <div class="alert alert-info mt-4">

                <i class="
                    fa-solid
                    fa-shield-halved
                    me-2
                "></i>

                The assistant only receives
                information associated with your
                authenticated student account.

            </div>

        </div>

    </div>

</div>


<?php
require_once '../includes/footer.php';
?>