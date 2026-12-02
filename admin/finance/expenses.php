<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

$page_title = 'Expense Management';

$search = trim($_GET['search'] ?? '');
$category = trim($_GET['category'] ?? '');

$params = [];

$sql = "
    SELECT
        e.*,
        u.email AS created_by_email
    FROM expenses e
    LEFT JOIN users u ON u.id = e.created_by
    WHERE 1=1
";

if ($search !== '') {
    $sql .= "
        AND (
            e.expense_title LIKE :search
            OR e.category LIKE :search
            OR e.reference_no LIKE :search
        )
    ";

    $params['search'] = '%' . $search . '%';
}

if ($category !== '') {
    $sql .= " AND e.category = :category";
    $params['category'] = $category;
}

$sql .= " ORDER BY e.expense_date DESC, e.id DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);

$expenses = $stmt->fetchAll();

$categories = $pdo
    ->query("
        SELECT DISTINCT category
        FROM expenses
        WHERE category <> ''
        ORDER BY category
    ")
    ->fetchAll(PDO::FETCH_COLUMN);

$total_expenses = 0;

foreach ($expenses as $expense) {
    $total_expenses += (float) $expense['amount'];
}

require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';
?>

<div class="main-content">

    <div class="container-fluid py-4">

        <div class="d-flex justify-content-between align-items-center mb-4">

            <div>
                <h2 class="fw-bold">
                    <i class="fa-solid fa-money-bill-transfer"></i>
                    Expense Management
                </h2>

                <p class="text-muted mb-0">
                    Manage school expenses and financial records.
                </p>
            </div>

            <div>
                <a href="finance-report.php"
                   class="btn btn-outline-success me-2">
                    <i class="fa-solid fa-chart-column"></i>
                    Finance Report
                </a>

                <a href="expenses.php?action=add"
                   class="btn btn-success">
                    <i class="fa-solid fa-plus"></i>
                    Add Expense
                </a>
            </div>

        </div>

        <?php if (function_exists('display_alerts')): ?>
            <?php display_alerts(); ?>
        <?php endif; ?>

        <?php if (($_GET['action'] ?? '') === 'add'): ?>

            <div class="card shadow-sm mb-4">
                <div class="card-header">
                    <h5 class="mb-0">
                        Add New Expense
                    </h5>
                </div>

                <div class="card-body">

                    <form method="POST"
                          action="expense-save.php">

                        <?= csrf_field(); ?>

                        <div class="row">

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Expense Title
                                </label>

                                <input type="text"
                                       name="expense_title"
                                       class="form-control"
                                       maxlength="200"
                                       required>

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Category
                                </label>

                                <input type="text"
                                       name="category"
                                       class="form-control"
                                       list="expenseCategories"
                                       placeholder="e.g. Salary"
                                       required>

                                <datalist id="expenseCategories">
                                    <option value="Salary">
                                    <option value="Electricity">
                                    <option value="Internet">
                                    <option value="Stationery">
                                    <option value="Maintenance">
                                    <option value="Transport">
                                    <option value="Rent">
                                    <option value="Teaching Materials">
                                    <option value="Other">
                                </datalist>

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Amount (NPR)
                                </label>

                                <input type="number"
                                       name="amount"
                                       class="form-control"
                                       min="0.01"
                                       step="0.01"
                                       required>

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Expense Date
                                </label>

                                <input type="date"
                                       name="expense_date"
                                       class="form-control"
                                       value="<?= date('Y-m-d'); ?>"
                                       required>

                            </div>

                            <div class="col-md-4 mb-3">

                                <label class="form-label">
                                    Payment Method
                                </label>

                                <select name="payment_method"
                                        class="form-select"
                                        required>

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

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Reference Number
                                </label>

                                <input type="text"
                                       name="reference_no"
                                       class="form-control"
                                       maxlength="100">

                            </div>

                            <div class="col-md-6 mb-3">

                                <label class="form-label">
                                    Description
                                </label>

                                <input type="text"
                                       name="description"
                                       class="form-control">

                            </div>

                        </div>

                        <button type="submit"
                                class="btn btn-success">

                            <i class="fa-solid fa-save"></i>
                            Save Expense

                        </button>

                        <a href="expenses.php"
                           class="btn btn-secondary">

                            Cancel

                        </a>

                    </form>

                </div>
            </div>

        <?php endif; ?>


        <!-- Summary -->

        <div class="row mb-4">

            <div class="col-md-4">

                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        <div class="text-muted">
                            Displayed Expenses
                        </div>

                        <h3 class="fw-bold">
                            Rs. <?= number_format($total_expenses, 2); ?>
                        </h3>

                    </div>

                </div>

            </div>

            <div class="col-md-4">

                <div class="card shadow-sm border-0">

                    <div class="card-body">

                        <div class="text-muted">
                            Total Records
                        </div>

                        <h3 class="fw-bold">
                            <?= count($expenses); ?>
                        </h3>

                    </div>

                </div>

            </div>

        </div>


        <!-- Search -->

        <div class="card shadow-sm mb-4">

            <div class="card-body">

                <form method="GET"
                      class="row g-3">

                    <div class="col-md-5">

                        <input type="text"
                               name="search"
                               class="form-control"
                               placeholder="Search expense..."
                               value="<?= htmlspecialchars($search); ?>">

                    </div>

                    <div class="col-md-4">

                        <select name="category"
                                class="form-select">

                            <option value="">
                                All Categories
                            </option>

                            <?php foreach ($categories as $cat): ?>

                                <option value="<?= htmlspecialchars($cat); ?>"
                                    <?= $category === $cat ? 'selected' : ''; ?>>

                                    <?= htmlspecialchars($cat); ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>

                    <div class="col-md-3">

                        <button class="btn btn-primary">
                            <i class="fa-solid fa-search"></i>
                            Search
                        </button>

                        <a href="expenses.php"
                           class="btn btn-secondary">
                            Reset
                        </a>

                    </div>

                </form>

            </div>

        </div>


        <!-- Expense Table -->

        <div class="card shadow-sm">

            <div class="card-header">

                <h5 class="mb-0">
                    Expense Records
                </h5>

            </div>

            <div class="card-body p-0">

                <div class="table-responsive">

                    <table class="table table-hover mb-0">

                        <thead>

                            <tr>
                                <th>#</th>
                                <th>Title</th>
                                <th>Category</th>
                                <th>Amount</th>
                                <th>Date</th>
                                <th>Method</th>
                                <th>Reference</th>
                                <th>Action</th>
                            </tr>

                        </thead>

                        <tbody>

                        <?php if (!$expenses): ?>

                            <tr>
                                <td colspan="8"
                                    class="text-center py-4">

                                    No expenses found.

                                </td>
                            </tr>

                        <?php else: ?>

                            <?php foreach ($expenses as $index => $expense): ?>

                                <tr>

                                    <td>
                                        <?= $index + 1; ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($expense['expense_title']); ?>
                                    </td>

                                    <td>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($expense['category']); ?>
                                        </span>
                                    </td>

                                    <td class="fw-bold">
                                        Rs.
                                        <?= number_format((float)$expense['amount'], 2); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($expense['expense_date']); ?>
                                    </td>

                                    <td>
                                        <?= ucfirst(htmlspecialchars($expense['payment_method'])); ?>
                                    </td>

                                    <td>
                                        <?= htmlspecialchars($expense['reference_no'] ?? '-'); ?>
                                    </td>

                                    <td>

                                        <a href="expense-delete.php?id=<?= (int)$expense['id']; ?>"
                                           class="btn btn-sm btn-outline-danger"
                                           onclick="return confirm('Delete this expense?');">

                                            <i class="fa-solid fa-trash"></i>

                                        </a>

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

</div>

<?php require_once '../../includes/footer.php'; ?>