<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

$id =
    (int) ($_GET['id'] ?? 0);


if ($id <= 0) {

    header('Location: payments.php');
    exit;
}


$stmt = $pdo->prepare("
    SELECT
        p.*,

        s.name AS student_name,
        s.student_id,
        s.admission_no,
        s.phone,

        c.name AS class_name

    FROM payments p

    INNER JOIN students s
        ON s.id = p.student_id

    LEFT JOIN classes c
        ON c.id = s.class_id

    WHERE p.id = :id

    LIMIT 1
");

$stmt->execute([
    ':id' => $id
]);

$payment =
    $stmt->fetch();


if (!$payment) {

    $_SESSION['error'] =
        'Payment not found.';

    header('Location: payments.php');
    exit;
}


?>

<!DOCTYPE html>

<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1"
    >

    <title>
        Fee Receipt - Gyan Kendra
    </title>

    <link
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
        rel="stylesheet"
    >

    <style>

        body {
            background: #f5f7f9;
        }

        .receipt {
            max-width: 800px;
            margin: 40px auto;
            background: white;
            padding: 45px;
            box-shadow: 0 5px 25px rgba(0,0,0,.08);
        }

        .school-title {
            font-size: 28px;
            font-weight: 700;
        }

        .receipt-title {
            letter-spacing: 2px;
            font-weight: 700;
        }

        .amount-box {
            font-size: 28px;
            font-weight: 700;
        }

        @media print {

            body {
                background: white;
            }

            .receipt {
                margin: 0;
                box-shadow: none;
                max-width: none;
            }

            .no-print {
                display: none !important;
            }

        }

    </style>

</head>


<body>

<div class="receipt">


    <div class="text-center mb-4">

        <div class="school-title">
            Gyan Kendra
        </div>

        <div class="text-muted">
            Education Management System
        </div>

        <div class="receipt-title mt-3">
            FEE PAYMENT RECEIPT
        </div>

    </div>


    <div class="row mb-4">

        <div class="col-6">

            <strong>
                Receipt No:
            </strong>

            GK-<?= str_pad(
                $payment['id'],
                6,
                '0',
                STR_PAD_LEFT
            ) ?>

        </div>


        <div class="col-6 text-end">

            <strong>
                Date:
            </strong>

            <?= date(
                'M d, Y',
                strtotime(
                    $payment['payment_date']
                )
            ) ?>

        </div>

    </div>


    <hr>


    <div class="row g-3 my-4">

        <div class="col-md-6">

            <small class="text-muted">
                Student Name
            </small>

            <div class="fw-semibold">

                <?= htmlspecialchars(
                    $payment['student_name']
                ) ?>

            </div>

        </div>


        <div class="col-md-6">

            <small class="text-muted">
                Student ID
            </small>

            <div class="fw-semibold">

                <?= htmlspecialchars(
                    $payment['student_id']
                ) ?>

            </div>

        </div>


        <div class="col-md-6">

            <small class="text-muted">
                Admission No.
            </small>

            <div class="fw-semibold">

                <?= htmlspecialchars(
                    $payment['admission_no']
                ) ?>

            </div>

        </div>


        <div class="col-md-6">

            <small class="text-muted">
                Class
            </small>

            <div class="fw-semibold">

                <?= htmlspecialchars(
                    $payment['class_name']
                    ?? '-'
                ) ?>

            </div>

        </div>

    </div>


    <table class="table table-bordered">

        <thead>

        <tr>

            <th>
                Description
            </th>

            <th>
                Payment Method
            </th>

            <th class="text-end">
                Amount
            </th>

        </tr>

        </thead>


        <tbody>

        <tr>

            <td>
                Student Fee Payment
            </td>

            <td>

                <?= htmlspecialchars(
                    ucfirst(
                        $payment[
                            'payment_method'
                        ]
                    )
                ) ?>

            </td>

            <td class="text-end">

                Rs.
                <?= number_format(
                    (float)
                    $payment['amount'],
                    2
                ) ?>

            </td>

        </tr>

        </tbody>


        <tfoot>

        <tr>

            <th colspan="2">
                Total Paid
            </th>

            <th class="text-end amount-box">

                Rs.
                <?= number_format(
                    (float)
                    $payment['amount'],
                    2
                ) ?>

            </th>

        </tr>

        </tfoot>

    </table>


    <?php if (!empty($payment['transaction_id'])): ?>

        <div class="mt-4">

            <strong>
                Transaction / Reference:
            </strong>

            <?= htmlspecialchars(
                $payment['transaction_id']
            ) ?>

        </div>

    <?php endif; ?>


    <div class="text-center text-muted mt-5">

        This is a computer-generated receipt.

    </div>


    <div class="text-center mt-4 no-print">

        <button
            onclick="window.print()"
            class="btn btn-primary"
        >
            Print Receipt
        </button>

        <a
            href="payments.php"
            class="btn btn-light"
        >
            Back
        </a>

    </div>

</div>

</body>

</html>