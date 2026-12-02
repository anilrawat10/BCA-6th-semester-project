<?php

require_once 'includes/auth.php';

require_student();

$student = current_student();

if (!$student) {
    exit('Student profile not found.');
}

$student_id = (int)$student['id'];


/*
|--------------------------------------------------------------------------
| Fee Summary
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(amount), 0)
    FROM fees
    WHERE student_id = :student_id
");

$stmt->execute([
    'student_id' => $student_id
]);

$total_fee =
    (float)$stmt->fetchColumn();


$stmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(amount), 0)
    FROM payments
    WHERE student_id = :student_id
      AND status = 'success'
");

$stmt->execute([
    'student_id' => $student_id
]);

$paid =
    (float)$stmt->fetchColumn();


$pending =
    max(
        0,
        $total_fee - $paid
    );


/*
|--------------------------------------------------------------------------
| Fee Records
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        id,
        fee_type,
        amount,
        due_date,
        academic_session,
        description,
        status

    FROM fees

    WHERE student_id = :student_id

    ORDER BY
        due_date ASC,
        id DESC
");

$stmt->execute([
    'student_id' => $student_id
]);

$fees = $stmt->fetchAll();


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            My Fees
        </h2>

        <p class="text-muted">
            View your fees, payments and outstanding balance.
        </p>

    </div>


    <!-- Summary -->

    <div class="row g-4 mb-4">

        <div class="col-md-4">

            <div class="student-stat-card">

                <div class="stat-icon fees">
                    <i class="fa-solid fa-file-invoice-dollar"></i>
                </div>

                <div>

                    <span class="stat-label">
                        Total Fees
                    </span>

                    <h3>
                        Rs.
                        <?= number_format(
                            $total_fee,
                            2
                        ); ?>
                    </h3>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="student-stat-card">

                <div class="stat-icon attendance">
                    <i class="fa-solid fa-circle-check"></i>
                </div>

                <div>

                    <span class="stat-label">
                        Paid
                    </span>

                    <h3>
                        Rs.
                        <?= number_format(
                            $paid,
                            2
                        ); ?>
                    </h3>

                </div>

            </div>

        </div>


        <div class="col-md-4">

            <div class="student-stat-card">

                <div class="stat-icon exams">
                    <i class="fa-solid fa-wallet"></i>
                </div>

                <div>

                    <span class="stat-label">
                        Outstanding
                    </span>

                    <h3>
                        Rs.
                        <?= number_format(
                            $pending,
                            2
                        ); ?>
                    </h3>

                </div>

            </div>

        </div>

    </div>


    <!-- Payment Button -->

    <?php if ($pending > 0): ?>

        <div class="card shadow-sm mb-4">

            <div class="card-body
                        d-flex
                        justify-content-between
                        align-items-center">

                <div>

                    <h5 class="mb-1">
                        Pay Your Outstanding Fees
                    </h5>

                    <p class="text-muted mb-0">

                        Outstanding amount:

                        <strong>
                            Rs.
                            <?= number_format(
                                $pending,
                                2
                            ); ?>
                        </strong>

                    </p>

                </div>


                <a
                    href="online-payment.php"
                    class="btn btn-success"
                >

                    <i class="fa-solid fa-credit-card"></i>

                    Pay Online

                </a>

            </div>

        </div>

    <?php else: ?>

        <div class="alert alert-success">

            <i class="fa-solid fa-circle-check"></i>

            Your current fees are fully paid.

        </div>

    <?php endif; ?>


    <!-- Fee Details -->

    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0">
                Fee Details
            </h5>

        </div>

        <div class="table-responsive">

            <table class="table table-hover mb-0">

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

                <?php if (!$fees): ?>

                    <tr>

                        <td colspan="5"
                            class="text-center py-4">

                            No fee records found.

                        </td>

                    </tr>

                <?php else: ?>

                    <?php foreach ($fees as $fee): ?>

                        <tr>

                            <td>

                                <?= htmlspecialchars(
                                    $fee['fee_type']
                                ); ?>

                            </td>

                            <td>

                                Rs.
                                <?= number_format(
                                    (float)$fee['amount'],
                                    2
                                ); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    $fee['due_date'] ?? '-'
                                ); ?>

                            </td>

                            <td>

                                <?= htmlspecialchars(
                                    $fee['academic_session'] ?? '-'
                                ); ?>

                            </td>

                            <td>

                                <?php if (
                                    $fee['status'] === 'paid'
                                ): ?>

                                    <span class="badge bg-success">
                                        Paid
                                    </span>

                                <?php else: ?>

                                    <span class="badge bg-warning text-dark">
                                        Pending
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