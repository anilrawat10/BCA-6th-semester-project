<?php

require_once __DIR__ . '/includes/auth.php';
require_once __DIR__ . '/../config/config.php';

require_admin();

$page_title = 'Fee Management';
$page_subtitle = 'Manage student fees and outstanding balances';

$search = trim($_GET['search'] ?? '');
$status = trim($_GET['status'] ?? '');

$where = [];
$params = [];

if ($search !== '') {
    $where[] = "
        (
            s.name LIKE :search
            OR s.student_id LIKE :search
            OR s.admission_no LIKE :search
        )
    ";

    $params[':search'] = '%' . $search . '%';
}

if ($status !== '') {
    $where[] = "f.status = :status";
    $params[':status'] = $status;
}

$whereSql = '';

if (!empty($where)) {
    $whereSql = 'WHERE ' . implode(' AND ', $where);
}


$sql = "
    SELECT
        s.id,
        s.student_id,
        s.name,
        c.name AS class_name,

        COALESCE(SUM(f.amount), 0) AS total_fee,

        COALESCE(
            (
                SELECT SUM(p.amount)
                FROM payments p
                WHERE p.student_id = s.id
                AND p.status = 'success'
            ),
            0
        ) AS total_paid

    FROM students s

    LEFT JOIN classes c
        ON c.id = s.class_id

    LEFT JOIN fees f
        ON f.student_id = s.id

    $whereSql

    GROUP BY
        s.id,
        s.student_id,
        s.name,
        c.name

    ORDER BY s.name ASC
";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$students = $stmt->fetchAll();

require_once __DIR__ . '/../includes/header.php';
require_once __DIR__ . '/../includes/admin-sidebar.php';

?>

<div class="main-content">

    <?php require_once __DIR__ . '/../includes/navbar.php'; ?>

    <main class="page-content">

        <?php require_once __DIR__ . '/../includes/alerts.php'; ?>

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="mb-1">
                    Fee Management
                </h2>

                <p class="text-muted mb-0">
                    Manage student fees and outstanding balances.
                </p>
            </div>

            <a
                href="fee-add.php"
                class="btn btn-primary"
            >
                <i class="fa-solid fa-plus me-2"></i>
                Assign Fee
            </a>

        </div>


        <!-- Search -->

        <div class="card mb-4">

            <div class="card-body">

                <form method="GET">

                    <div class="row g-3">

                        <div class="col-md-8">

                            <label class="form-label">
                                Search Student
                            </label>

                            <input
                                type="text"
                                name="search"
                                class="form-control"
                                placeholder="Name, Student ID or Admission No."
                                value="<?= htmlspecialchars($search) ?>"
                            >

                        </div>

                        <div class="col-md-2">

                            <label class="form-label">
                                Fee Status
                            </label>

                            <select
                                name="status"
                                class="form-select"
                            >

                                <option value="">
                                    All
                                </option>

                                <option
                                    value="pending"
                                    <?= $status === 'pending'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Pending
                                </option>

                                <option
                                    value="paid"
                                    <?= $status === 'paid'
                                        ? 'selected'
                                        : '' ?>
                                >
                                    Paid
                                </option>

                            </select>

                        </div>

                        <div class="col-md-2 d-flex align-items-end">

                            <button
                                class="btn btn-primary w-100"
                                type="submit"
                            >
                                <i class="fa-solid fa-search me-2"></i>
                                Search
                            </button>

                        </div>

                    </div>

                </form>

            </div>

        </div>


        <!-- Fee Table -->

        <div class="card">

            <div class="card-header">

                <i class="fa-solid fa-money-bill-wave me-2"></i>

                Student Fee Accounts

            </div>

            <div class="table-responsive">

                <table class="table align-middle mb-0">

                    <thead>

                    <tr>
                        <th>Student</th>
                        <th>Class</th>
                        <th>Total Fee</th>
                        <th>Paid</th>
                        <th>Outstanding</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>

                    </thead>

                    <tbody>

                    <?php if (empty($students)): ?>

                        <tr>
                            <td
                                colspan="7"
                                class="text-center text-muted py-5"
                            >
                                No fee records found.
                            </td>
                        </tr>

                    <?php else: ?>

                        <?php foreach ($students as $student): ?>

                            <?php

                            $totalFee =
                                (float) $student['total_fee'];

                            $paid =
                                (float) $student['total_paid'];

                            $outstanding =
                                max(0, $totalFee - $paid);

                            ?>

                            <tr>

                                <td>

                                    <div class="fw-semibold">
                                        <?= htmlspecialchars(
                                            $student['name']
                                        ) ?>
                                    </div>

                                    <small class="text-muted">
                                        <?= htmlspecialchars(
                                            $student['student_id']
                                        ) ?>
                                    </small>

                                </td>

                                <td>
                                    <?= htmlspecialchars(
                                        $student['class_name']
                                        ?? '-'
                                    ) ?>
                                </td>

                                <td>
                                    Rs. <?= number_format(
                                        $totalFee,
                                        2
                                    ) ?>
                                </td>

                                <td class="text-success">
                                    Rs. <?= number_format(
                                        $paid,
                                        2
                                    ) ?>
                                </td>

                                <td class="text-danger fw-semibold">
                                    Rs. <?= number_format(
                                        $outstanding,
                                        2
                                    ) ?>
                                </td>

                                <td>

                                    <?php if ($outstanding <= 0): ?>

                                        <span class="badge bg-success">
                                            Paid
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-warning text-dark">
                                            Pending
                                        </span>

                                    <?php endif; ?>

                                </td>

                                <td class="text-end">

                                    <a
                                        href="payment-add.php?student_id=<?= (int) $student['id'] ?>"
                                        class="btn btn-sm btn-primary"
                                    >

                                        <i class="fa-solid fa-cash-register me-1"></i>

                                        Collect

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