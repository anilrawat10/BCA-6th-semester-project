<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

$student_id =
    (int) ($_GET['student_id'] ?? 0);


if ($student_id <= 0) {

    $_SESSION['error'] =
        'Invalid student.';

    header('Location: fees.php');
    exit;
}


// Student

$stmt = $pdo->prepare("
    SELECT
        s.*,
        c.name AS class_name

    FROM students s

    LEFT JOIN classes c
        ON c.id = s.class_id

    WHERE s.id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $student_id
]);

$student =
    $stmt->fetch();


if (!$student) {

    $_SESSION['error'] =
        'Student not found.';

    header('Location: fees.php');
    exit;
}


// Total fee

$stmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(amount), 0)

    FROM fees

    WHERE student_id = :student_id
");

$stmt->execute([
    ':student_id' => $student_id
]);

$totalFee =
    (float) $stmt->fetchColumn();


// Total paid

$stmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(amount), 0)

    FROM payments

    WHERE student_id = :student_id
    AND status = 'success'
");

$stmt->execute([
    ':student_id' => $student_id
]);

$totalPaid =
    (float) $stmt->fetchColumn();


$outstanding =
    max(
        0,
        $totalFee - $totalPaid
    );


$page_title = 'Collect Fee';
$page_subtitle = $student['name'];

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="page-content">

        <?php require_once __DIR__ . '/../includes/alerts.php'; ?>


        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>

                <h2>
                    Collect Fee
                </h2>

                <p class="text-muted">
                    Record a payment from the student.
                </p>

            </div>

            <a
                href="fees.php"
                class="btn btn-light"
            >
                Back
            </a>

        </div>


        <div class="row g-4">


            <!-- Summary -->

            <div class="col-lg-5">

                <div class="card">

                    <div class="card-header">
                        Student Fee Summary
                    </div>

                    <div class="card-body">

                        <h4>
                            <?= htmlspecialchars(
                                $student['name']
                            ) ?>
                        </h4>

                        <p class="text-muted">

                            <?= htmlspecialchars(
                                $student['student_id']
                            ) ?>

                            ·

                            <?= htmlspecialchars(
                                $student['class_name']
                                ?? '-'
                            ) ?>

                        </p>


                        <hr>


                        <div class="d-flex justify-content-between mb-3">

                            <span>
                                Total Fee
                            </span>

                            <strong>
                                Rs. <?= number_format(
                                    $totalFee,
                                    2
                                ) ?>
                            </strong>

                        </div>


                        <div class="d-flex justify-content-between mb-3">

                            <span>
                                Total Paid
                            </span>

                            <strong class="text-success">
                                Rs. <?= number_format(
                                    $totalPaid,
                                    2
                                ) ?>
                            </strong>

                        </div>


                        <div class="d-flex justify-content-between">

                            <span>
                                Outstanding
                            </span>

                            <strong class="text-danger fs-5">
                                Rs. <?= number_format(
                                    $outstanding,
                                    2
                                ) ?>
                            </strong>

                        </div>

                    </div>

                </div>

            </div>


            <!-- Payment -->

            <div class="col-lg-7">

                <form
                    method="POST"
                    action="payment-save.php"
                >

                    <?= csrf_field() ?>

                    <input
                        type="hidden"
                        name="student_id"
                        value="<?= (int) $student['id'] ?>"
                    >


                    <div class="card">

                        <div class="card-header">
                            Payment Information
                        </div>

                        <div class="card-body">

                            <div class="mb-3">

                                <label class="form-label">
                                    Payment Amount
                                    <span class="text-danger">*</span>
                                </label>

                                <input
                                    type="number"
                                    name="amount"
                                    class="form-control form-control-lg"
                                    min="0.01"
                                    max="<?= htmlspecialchars(
                                        $outstanding
                                    ) ?>"
                                    step="0.01"
                                    required
                                >

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Payment Method
                                </label>

                                <select
                                    name="payment_method"
                                    class="form-select"
                                    required
                                >

                                    <option value="cash">
                                        Cash
                                    </option>

                                    <option value="bank">
                                        Bank Transfer
                                    </option>

                                    <option value="other">
                                        Other
                                    </option>

                                </select>

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Payment Date
                                </label>

                                <input
                                    type="date"
                                    name="payment_date"
                                    class="form-control"
                                    value="<?= date('Y-m-d') ?>"
                                    required
                                >

                            </div>


                            <div class="mb-3">

                                <label class="form-label">
                                    Reference / Transaction No.
                                </label>

                                <input
                                    type="text"
                                    name="transaction_id"
                                    class="form-control"
                                    maxlength="100"
                                >

                            </div>


                            <div class="mb-0">

                                <label class="form-label">
                                    Remarks
                                </label>

                                <textarea
                                    name="remarks"
                                    class="form-control"
                                    rows="3"
                                    maxlength="500"
                                ></textarea>

                            </div>

                        </div>


                        <div class="card-footer text-end">

                            <?php if ($outstanding > 0): ?>

                                <button
                                    type="submit"
                                    class="btn btn-success"
                                >

                                    <i
                                        class="
                                            fa-solid
                                            fa-money-bill-wave
                                            me-2
                                        "
                                    ></i>

                                    Record Payment

                                </button>

                            <?php else: ?>

                                <span class="text-success">

                                    <i
                                        class="
                                            fa-solid
                                            fa-circle-check
                                            me-1
                                        "
                                    ></i>

                                    Fee Fully Paid

                                </span>

                            <?php endif; ?>

                        </div>

                    </div>

                </form>

            </div>

        </div>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>