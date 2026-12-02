<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

$page_title = 'Payment History';
$page_subtitle = 'View collected fees and payment records';


$search =
    trim($_GET['search'] ?? '');

$method =
    trim($_GET['method'] ?? '');

$where = [];
$params = [];


if ($search !== '') {

    $where[] = "
        (
            s.name LIKE :search
            OR s.student_id LIKE :search
            OR p.transaction_id LIKE :search
        )
    ";

    $params[':search'] =
        '%' . $search . '%';
}


if ($method !== '') {

    $where[] =
        'p.payment_method = :method';

    $params[':method'] =
        $method;
}


$whereSql = '';

if (!empty($where)) {

    $whereSql =
        'WHERE ' .
        implode(
            ' AND ',
            $where
        );
}


$sql = "
    SELECT
        p.id,
        p.amount,
        p.payment_method,
        p.transaction_id,
        p.payment_date,
        p.status,

        s.name AS student_name,
        s.student_id

    FROM payments p

    INNER JOIN students s
        ON s.id = p.student_id

    $whereSql

    ORDER BY p.payment_date DESC,
             p.id DESC
";

$stmt =
    $pdo->prepare($sql);

$stmt->execute($params);

$payments =
    $stmt->fetchAll();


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
                    Payment History
                </h2>

                <p class="text-muted mb-0">
                    All recorded student payments.
                </p>

            </div>

        </div>


        <div class="card mb-4">

            <div class="card-body">

                <form method="GET">

                    <div class="row g-3">

                        <div class="col-md-7">

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Search student or transaction..."
                                value="<?= htmlspecialchars(
                                    $search
                                ) ?>"
                            >

                        </div>


                        <div class="col-md-3">

                            <select
                                name="method"
                                class="form-select"
                            >

                                <option value="">
                                    All Methods
                                </option>

                                <option
                                    value="cash"
                                    <?= $method === 'cash'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Cash
                                </option>

                                <option
                                    value="bank"
                                    <?= $method === 'bank'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Bank
                                </option>

                                <option
                                    value="other"
                                    <?= $method === 'other'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Other
                                </option>

                            </select>

                        </div>


                        <div class="col-md-2">

                            <button
                                class="btn btn-primary w-100"
                            >

                                <i
                                    class="fa-solid fa-search me-2"
                                ></i>

                                Search

                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        <div class="card">

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>

                    <tr>

                        <th>Student</th>
                        <th>Amount</th>
                        <th>Method</th>
                        <th>Transaction</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th class="text-end">Receipt</th>

                    </tr>

                    </thead>


                    <tbody>

                    <?php if (empty($payments)): ?>

                        <tr>

                            <td
                                colspan="7"
                                class="text-center text-muted py-5"
                            >

                                No payments found.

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
                                        ucfirst(
                                            $payment[
                                                'payment_method'
                                            ]
                                        )
                                    ) ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $payment[
                                            'transaction_id'
                                        ]
                                        ?? '-'
                                    ) ?>

                                </td>


                                <td>

                                    <?= date(
                                        'M d, Y',
                                        strtotime(
                                            $payment[
                                                'payment_date'
                                            ]
                                        )
                                    ) ?>

                                </td>


                                <td>

                                    <span
                                        class="
                                            badge
                                            <?= $payment['status']
                                                === 'success'
                                                ? 'bg-success'
                                                : 'bg-danger'
                                            ?>
                                        "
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


                                <td class="text-end">

                                    <a
                                        href="payment-receipt.php?id=<?= (int) $payment['id'] ?>"
                                        class="btn btn-sm btn-outline-primary"
                                        target="_blank"
                                    >

                                        <i
                                            class="
                                                fa-solid
                                                fa-receipt
                                                me-1
                                            "
                                        ></i>

                                        Receipt

                                    </a>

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