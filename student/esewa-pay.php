<?php

require_once __DIR__ . '/../config/config.php';

if (!function_exists('require_student')) {
    require_once __DIR__ . '/../student/includes/auth.php';
}

require_student();


$studentId = (int) ($_SESSION['student_id'] ?? 0);

if ($studentId <= 0) {

    $_SESSION['error'] =
        'Student account is not properly linked.';

    header('Location: dashboard.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Student
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        s.id,
        s.student_id,
        s.name,
        s.email,
        s.phone

    FROM students s

    WHERE s.id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $studentId
]);

$student = $stmt->fetch();


if (!$student) {

    $_SESSION['error'] =
        'Student record not found.';

    header('Location: dashboard.php');
    exit;
}


/*
|--------------------------------------------------------------------------
| Total Fee
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(amount), 0)

    FROM fees

    WHERE student_id = :student_id
");

$stmt->execute([
    ':student_id' => $studentId
]);

$totalFee =
    (float) $stmt->fetchColumn();


/*
|--------------------------------------------------------------------------
| Successful Payments
|--------------------------------------------------------------------------
*/

$stmt = $pdo->prepare("
    SELECT
        COALESCE(SUM(amount), 0)

    FROM payments

    WHERE student_id = :student_id

    AND status = 'success'
");

$stmt->execute([
    ':student_id' => $studentId
]);

$totalPaid =
    (float) $stmt->fetchColumn();


$outstanding =
    max(
        0,
        $totalFee - $totalPaid
    );


$page_title = 'Pay Fee';
$page_subtitle = 'Online fee payment';

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/student-sidebar.php';

?>

<div class="main-content">

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="page-content">

        <?php require_once __DIR__ . '/../includes/alerts.php'; ?>


        <div class="mb-4">

            <h2>
                Pay Fee
            </h2>

            <p class="text-muted">
                Pay your outstanding Gyan Kendra fees online.
            </p>

        </div>


        <!-- Balance -->

        <div class="card mb-4">

            <div class="card-body">

                <div class="row text-center">

                    <div class="col-md-4">

                        <small class="text-muted">
                            Total Fee
                        </small>

                        <h3>
                            Rs.
                            <?= number_format(
                                $totalFee,
                                2
                            ) ?>
                        </h3>

                    </div>


                    <div class="col-md-4">

                        <small class="text-muted">
                            Total Paid
                        </small>

                        <h3 class="text-success">

                            Rs.
                            <?= number_format(
                                $totalPaid,
                                2
                            ) ?>

                        </h3>

                    </div>


                    <div class="col-md-4">

                        <small class="text-muted">
                            Outstanding
                        </small>

                        <h3 class="text-danger">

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


        <?php if ($outstanding <= 0): ?>

            <div class="alert alert-success">

                <i class="fa-solid fa-circle-check me-2"></i>

                Your fees are fully paid.

            </div>

        <?php else: ?>


            <div class="card">

                <div class="card-header">

                    <i class="fa-solid fa-credit-card me-2"></i>

                    Online Payment

                </div>


                <div class="card-body">

                    <form
                        method="POST"
                        action="esewa-pay.php"
                        class="mb-3"
                    >

                        <?= csrf_field() ?>

                        <div class="mb-3">

                            <label class="form-label">
                                Payment Amount
                            </label>

                            <input
                                type="number"
                                name="amount"
                                class="form-control"
                                min="1"
                                max="<?= htmlspecialchars(
                                    $outstanding
                                ) ?>"
                                step="0.01"
                                value="<?= htmlspecialchars(
                                    $outstanding
                                ) ?>"
                                required
                            >

                        </div>


                        <button
                            type="submit"
                            class="btn btn-success w-100"
                        >

                            <i class="fa-solid fa-wallet me-2"></i>

                            Pay with eSewa

                        </button>

                    </form>


                    <hr>


                    <form
                        method="POST"
                        action="khalti-pay.php"
                    >

                        <?= csrf_field() ?>

                        <input
                            type="hidden"
                            name="amount"
                            value="<?= htmlspecialchars(
                                $outstanding
                            ) ?>"
                        >


                        <button
                            type="submit"
                            class="btn btn-primary w-100"
                        >

                            <i class="fa-solid fa-mobile-screen-button me-2"></i>

                            Pay with Khalti

                        </button>

                    </form>

                </div>

            </div>


        <?php endif; ?>

    </main>

    <?php require_once __DIR__ . '/../includes/footer.php'; ?>

</div>