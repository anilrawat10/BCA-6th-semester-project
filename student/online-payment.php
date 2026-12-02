<?php

require_once 'includes/auth.php';
require_once '../includes/payment-functions.php';

require_student();

$student = current_student();

if (!$student) {
    exit('Student profile not found.');
}

$student_id = (int)$student['id'];

$pending =
    student_outstanding(
        $pdo,
        $student_id
    );


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="mb-4">

        <h2 class="fw-bold">
            Online Fee Payment
        </h2>

        <p class="text-muted">
            Select your payment method.
        </p>

    </div>


    <?php if ($pending <= 0): ?>

        <div class="alert alert-success">

            No outstanding fee is available for payment.

        </div>

    <?php else: ?>


        <div class="row justify-content-center">

            <div class="col-lg-7">

                <div class="card shadow-sm">

                    <div class="card-body">

                        <div class="alert alert-info">

                            Outstanding Balance:

                            <strong>

                                Rs.
                                <?= number_format(
                                    $pending,
                                    2
                                ); ?>

                            </strong>

                        </div>


                        <form method="POST"
                              action="payment/<?= '' ?>">

                            <?= csrf_field(); ?>

                        </form>


                        <div class="mb-3">

                            <label class="form-label">

                                Payment Amount

                            </label>

                            <input
                                type="number"
                                id="payment_amount"
                                class="form-control"
                                min="1"
                                max="<?= htmlspecialchars(
                                    $pending
                                ); ?>"
                                step="0.01"
                                value="<?= htmlspecialchars(
                                    $pending
                                ); ?>"
                            >

                            <small class="text-muted">

                                Maximum:

                                Rs.
                                <?= number_format(
                                    $pending,
                                    2
                                ); ?>

                            </small>

                        </div>


                        <div class="row g-3">

                            <div class="col-md-6">

                                <form
                                    method="POST"
                                    action="payment/esewa-initiate.php"
                                >

                                    <?= csrf_field(); ?>

                                    <input
                                        type="hidden"
                                        name="amount"
                                        class="gateway-amount"
                                        value="<?= htmlspecialchars(
                                            $pending
                                        ); ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-success w-100"
                                    >

                                        <i class="fa-solid fa-wallet"></i>

                                        Pay with eSewa

                                    </button>

                                </form>

                            </div>


                            <div class="col-md-6">

                                <form
                                    method="POST"
                                    action="payment/khalti-initiate.php"
                                >

                                    <?= csrf_field(); ?>

                                    <input
                                        type="hidden"
                                        name="amount"
                                        class="gateway-amount"
                                        value="<?= htmlspecialchars(
                                            $pending
                                        ); ?>"
                                    >

                                    <button
                                        type="submit"
                                        class="btn btn-dark w-100"
                                    >

                                        <i class="fa-solid fa-wallet"></i>

                                        Pay with Khalti

                                    </button>

                                </form>

                            </div>

                        </div>


                        <div class="mt-4">

                            <a
                                href="payment-history.php"
                                class="btn btn-outline-secondary"
                            >

                                <i class="fa-solid fa-clock-rotate-left"></i>

                                Payment History

                            </a>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    <?php endif; ?>

</div>

</div>

<script>

document.addEventListener(
    'DOMContentLoaded',
    function () {

        const amount =
            document.getElementById(
                'payment_amount'
            );

        const gatewayAmounts =
            document.querySelectorAll(
                '.gateway-amount'
            );

        function updateAmount() {

            gatewayAmounts.forEach(
                function (input) {

                    input.value =
                        amount.value;

                }
            );

        }

        amount.addEventListener(
            'input',
            updateAmount
        );

    }
);

</script>

<?php require_once '../includes/footer.php'; ?>