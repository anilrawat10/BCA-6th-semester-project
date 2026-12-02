<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_student();

$student =
    current_student();

$student_id =
    (int)$student['id'];


$stmt = $pdo->prepare("
    SELECT

        fee_type,

        amount,

        due_date,

        academic_session,

        status

    FROM fees

    WHERE student_id = :student_id

    ORDER BY
        due_date DESC
");

$stmt->execute([
    'student_id' =>
        $student_id
]);

$fees =
    $stmt->fetchAll();


$stmt = $pdo->prepare("
    SELECT
        COALESCE(
            SUM(amount),
            0
        )

    FROM payments

    WHERE student_id = :student_id

    AND status = 'success'
");

$stmt->execute([
    'student_id' =>
        $student_id
]);

$paid =
    (float)$stmt->fetchColumn();


$total =
    0;

foreach (
    $fees
    as $fee
) {

    $total +=
        (float)$fee['amount'];
}


$outstanding =
    max(
        0,
        $total - $paid
    );


$page_title =
    'My Fee Report';

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/student-sidebar.php';
?>

<div class="container-fluid py-4">

    <h2 class="fw-bold mb-4">
        My Fee Report
    </h2>


    <div class="row g-4 mb-4">

        <div class="col-md-4">

            <div class="
                card
                border-0
                shadow-sm
                rounded-4
            ">

                <div class="card-body">

                    <small
                        class="text-muted">

                        Total Fee

                    </small>

                    <h3 class="fw-bold">

                        Rs.
                        <?= number_format(
                            $total,
                            2
                        ) ?>

                    </h3>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="
                card
                border-0
                shadow-sm
                rounded-4
            ">

                <div class="card-body">

                    <small
                        class="text-muted">

                        Paid

                    </small>

                    <h3 class="fw-bold">

                        Rs.
                        <?= number_format(
                            $paid,
                            2
                        ) ?>

                    </h3>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="
                card
                border-0
                shadow-sm
                rounded-4
            ">

                <div class="card-body">

                    <small
                        class="text-muted">

                        Outstanding

                    </small>

                    <h3 class="fw-bold">

                        Rs.
                        <?= number_format(
                            $outstanding,
                            2
                        ) ?>

                    </h3>

                </div>

            </div>

        </div>

    </div>


    <div class="
        card
        border-0
        shadow-sm
        rounded-4
    ">

        <div class="card-body">

            <div class="table-responsive">

                <table class="
                    table
                    table-hover
                ">

                    <thead>

                        <tr>

                            <th>Fee Type</th>
                            <th>Amount</th>
                            <th>Due Date</th>
                            <th>Session</th>
                            <th>Status</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php foreach (
                        $fees
                        as $fee
                    ): ?>

                        <tr>

                            <td>
                                <?= htmlspecialchars(
                                    $fee[
                                        'fee_type'
                                    ]
                                ) ?>
                            </td>

                            <td>
                                Rs.
                                <?= number_format(
                                    (float)$fee[
                                        'amount'
                                    ],
                                    2
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $fee[
                                        'due_date'
                                    ] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    $fee[
                                        'academic_session'
                                    ] ?? '-'
                                ) ?>
                            </td>

                            <td>
                                <?= htmlspecialchars(
                                    ucfirst(
                                        $fee[
                                            'status'
                                        ]
                                    )
                                ) ?>
                            </td>

                        </tr>

                    <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

<?php
require_once '../../includes/footer.php';
?>