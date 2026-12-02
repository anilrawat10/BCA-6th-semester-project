<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

$page_title = 'Online Payments';
$page_subtitle = 'eSewa and Khalti payment transactions';


$stmt = $pdo->query("
    SELECT

        p.id,
        p.amount,
        p.payment_method,
        p.gateway,
        p.transaction_id,
        p.gateway_transaction_id,
        p.gateway_reference,
        p.payment_date,
        p.status,

        s.name AS student_name,
        s.student_id

    FROM payments p

    INNER JOIN students s
        ON s.id = p.student_id

    WHERE p.gateway IN
        ('esewa', 'khalti')

    ORDER BY
        p.id DESC
");

$payments =
    $stmt->fetchAll();


require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="page-content">

        <?php require_once __DIR__ . '/../includes/alerts.php'; ?>


        <div class="mb-4">

            <h2>
                Online Payments
            </h2>

            <p class="text-muted">
                Monitor eSewa and Khalti transactions.
            </p>

        </div>


        <div class="card">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>

                    <tr>

                        <th>Student</th>
                        <th>Gateway</th>
                        <th>Amount</th>
                        <th>Transaction</th>
                        <th>Date</th>
                        <th>Status</th>

                    </tr>

                    </thead>


                    <tbody>

                    <?php if (empty($payments)): ?>

                        <tr>

                            <td
                                colspan="6"
                                class="text-center text-muted py-5"
                            >

                                No online payments found.

                            </td>

                        </tr>

                    <?php else: ?>


                        <?php foreach ($payments as $payment): ?>

                            <tr>

                                <td>

                                    <div class="fw-semibold">

                                        <?= htmlspecialchars(
                                            $payment[
                                                'student_name'
                                            ]
                                        ) ?>

                                    </div>

                                    <small class="text-muted">

                                        <?= htmlspecialchars(
                                            $payment[
                                                'student_id'
                                            ]
                                        ) ?>

                                    </small>

                                </td>


                                <td>

                                    <span
                                        class="
                                            badge
                                            bg-primary
                                        "
                                    >

                                        <?= htmlspecialchars(
                                            strtoupper(
                                                $payment[
                                                    'gateway'
                                                ]
                                            )
                                        ) ?>

                                    </span>

                                </td>


                                <td class="fw-semibold">

                                    Rs.
                                    <?= number_format(
                                        (float)
                                        $payment['amount'],
                                        2
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $payment[
                                            'transaction_id'
                                        ]
                                        ??
                                        $payment[
                                            'gateway_transaction_id'
                                        ]
                                        ??
                                        '-'
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $payment[
                                            'payment_date'
                                        ]
                                    ) ?>

                                </td>


                                <td>

                                    <?php

                                    $badge =
                                        match (
                                            $payment['status']
                                        ) {

                                            'success' =>
                                                'bg-success',

                                            'pending' =>
                                                'bg-warning text-dark',

                                            default =>
                                                'bg-danger'

                                        };

                                    ?>

                                    <span
                                        class="badge <?= $badge ?>"
                                    >

                                        <?= htmlspecialchars(
                                            ucfirst(
                                                $payment[
                                                    'status'
                                                ]
                                            )
                                        ) ?>

                                    </span>

                                </td>

                            </tr>

                        <?php endforeach; ?>

                    <?php endif; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>