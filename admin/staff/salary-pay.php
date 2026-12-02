<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!verify_csrf_token($_POST['csrf_token'] ?? '')) {

        $_SESSION['error'] =
            'Invalid security token.';

        header('Location: salary.php');

        exit;
    }

    $id = filter_input(
        INPUT_POST,
        'id',
        FILTER_VALIDATE_INT
    );

    $payment_method =
        $_POST['payment_method'] ?? 'cash';

    $payment_date =
        $_POST['payment_date'] ?? date('Y-m-d');

    $transaction_id =
        trim($_POST['transaction_id'] ?? '');

    $remarks =
        trim($_POST['remarks'] ?? '');


    $allowed_methods = [
        'cash',
        'bank',
        'online',
        'other'
    ];


    if (!$id) {

        $_SESSION['error'] =
            'Invalid salary ID.';

        header('Location: salary.php');

        exit;
    }


    if (!in_array(
        $payment_method,
        $allowed_methods,
        true
    )) {

        $_SESSION['error'] =
            'Invalid payment method.';

        header(
            'Location: salary-pay.php?id=' . $id
        );

        exit;
    }


    try {

        $stmt = $pdo->prepare("
            UPDATE salary
            SET
                payment_status = 'paid',
                payment_date = :payment_date,
                payment_method = :payment_method,
                transaction_id = :transaction_id,
                remarks = :remarks
            WHERE id = :id
              AND payment_status = 'pending'
        ");

        $stmt->execute([

            'payment_date' => $payment_date,

            'payment_method' => $payment_method,

            'transaction_id' =>
                $transaction_id !== ''
                    ? $transaction_id
                    : null,

            'remarks' =>
                $remarks !== ''
                    ? $remarks
                    : null,

            'id' => $id

        ]);


        $_SESSION['success'] =
            'Salary marked as paid.';

        header('Location: salary.php');

        exit;

    } catch (Throwable $e) {

        error_log(
            'Salary payment error: ' .
            $e->getMessage()
        );

        $_SESSION['error'] =
            'Unable to process salary payment.';

        header(
            'Location: salary-pay.php?id=' . $id
        );

        exit;
    }
}


/*
|--------------------------------------------------------------------------
| Display Payment Form
|--------------------------------------------------------------------------
*/

$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);

if (!$id) {

    $_SESSION['error'] =
        'Invalid salary ID.';

    header('Location: salary.php');

    exit;
}


$stmt = $pdo->prepare("
    SELECT
        sal.*,
        s.full_name,
        s.staff_code
    FROM salary sal
    INNER JOIN staff s
        ON s.id = sal.staff_id
    WHERE sal.id = :id
    LIMIT 1
");

$stmt->execute([
    'id' => $id
]);

$salary = $stmt->fetch();


if (!$salary) {

    $_SESSION['error'] =
        'Salary record not found.';

    header('Location: salary.php');

    exit;
}


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0">
                Pay Salary
            </h5>

        </div>

        <div class="card-body">

            <div class="mb-4">

                <strong>
                    <?= htmlspecialchars(
                        $salary['full_name']
                    ); ?>
                </strong>

                <br>

                <small class="text-muted">

                    <?= htmlspecialchars(
                        $salary['staff_code']
                    ); ?>

                </small>

                <br>

                Salary:

                <strong>
                    Rs.
                    <?= number_format(
                        (float)$salary['net_salary'],
                        2
                    ); ?>
                </strong>

            </div>


            <form method="POST">

                <?= csrf_field(); ?>

                <input type="hidden"
                       name="id"
                       value="<?= (int)$salary['id']; ?>">


                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Payment Date
                        </label>

                        <input type="date"
                               name="payment_date"
                               class="form-control"
                               value="<?= date('Y-m-d'); ?>"
                               required>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Payment Method
                        </label>

                        <select name="payment_method"
                                class="form-select">

                            <option value="cash">
                                Cash
                            </option>

                            <option value="bank">
                                Bank
                            </option>

                            <option value="online">
                                Online
                            </option>

                            <option value="other">
                                Other
                            </option>

                        </select>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Transaction ID
                        </label>

                        <input type="text"
                               name="transaction_id"
                               class="form-control">

                    </div>


                    <div class="col-md-12 mb-3">

                        <label class="form-label">
                            Remarks
                        </label>

                        <textarea name="remarks"
                                  class="form-control"
                                  rows="3"></textarea>

                    </div>

                </div>


                <button class="btn btn-success">

                    <i class="fa-solid fa-check"></i>

                    Confirm Payment

                </button>

                <a href="salary.php"
                   class="btn btn-secondary">

                    Cancel

                </a>

            </form>

        </div>

    </div>

</div>

</div>

<?php require_once '../../includes/footer.php'; ?>