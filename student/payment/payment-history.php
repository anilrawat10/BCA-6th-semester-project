<?php

require_once 'includes/auth.php';

require_student();

$student_id =
    current_student_id();


$stmt = $pdo->prepare("
    SELECT
        id,
        amount,
        payment_method,
        transaction_id,
        payment_date,
        status,
        remarks

    FROM payments

    WHERE student_id = :student_id

    ORDER BY payment_date DESC, id DESC
");

$stmt->execute([
    'student_id' => $student_id
]);

$payments =
    $stmt->fetchAll();


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="d-flex
                justify-content-between
                align-items-center
                mb-4">

        <div>

            <h2 class="fw-bold">
                Payment History
            </h2>

            <p class="text-muted mb-0">
                Your fee payment records.
            </p>

        </div>


        <a
            href="fees.php"
            class="btn btn-outline-success"
        >

            <i class="fa-solid fa-arrow-left"></i>

            Back to Fees

        </a>

    </div>


    <div class="card shadow-sm">

        <div class="table-responsive">

            <table class="table table-hover mb-0">

                <thead>

                    <tr>

                        <th>Date</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Transaction</th>
                        <th>Status</th>

                    </tr>

                </thead>

                <tbody>

                <?php if (!$payments): ?>

                    <tr>

                        <td colspan="5"
                            class="text-center py-5">

                            No payment history found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($payments as $payment): ?>

                        <tr>

                            <td>

                                <?= htmlspecialchars(
                                    $payment['payment_date']
                                ); ?>

                            </td>

                            <td>

                                Rs.
                                <?= number_format(
                                    (float)$payment['amount'],
                                    2
                                ); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    ucfirst(
                                        $payment['payment_method']
                                    )
                                ); ?>

                            </td>

                            <td>

                                <code>

                                    <?= htmlspecialchars(
                                        $payment['transaction_id']
                                    ); ?>

                                </code>

                            </td>

                            <td>

                                <?php if (
                                    $payment['status']
                                    === 'success'
                                ): ?>

                                    <span class="badge bg-success">

                                        Success

                                    </span>

                                <?php elseif (
                                    $payment['status']
                                    === 'pending'
                                ): ?>

                                    <span class="badge bg-warning text-dark">

                                        Pending

                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-danger">

                                        <?= htmlspecialchars(
                                            ucfirst(
                                                $payment['status']
                                            )
                                        ); ?>

                                    </span>

                                <?php endif; ?>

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

<?php require_once '../includes/footer.php'; ?>