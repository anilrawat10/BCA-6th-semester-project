<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_admin();

$edit_id = filter_input(
    INPUT_GET,
    'edit',
    FILTER_VALIDATE_INT
);

$edit_notice = null;

if ($edit_id) {

    $stmt = $pdo->prepare("
        SELECT *
        FROM notices
        WHERE id = :id
        LIMIT 1
    ");

    $stmt->execute([
        'id' => $edit_id
    ]);

    $edit_notice = $stmt->fetch();
}


$stmt = $pdo->query("
    SELECT
        n.*,
        u.email AS creator_email
    FROM notices n
    LEFT JOIN users u
        ON u.id = n.created_by
    ORDER BY n.created_at DESC
");

$notices = $stmt->fetchAll();


require_once '../../includes/header.php';
require_once '../../includes/navbar.php';
require_once '../../includes/admin-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">

        <div>

            <h2 class="fw-bold">

                <i class="fa-solid fa-bullhorn"></i>

                Notices

            </h2>

            <p class="text-muted">
                Publish announcements and important information.
            </p>

        </div>

        <a href="messages.php"
           class="btn btn-outline-success">

            <i class="fa-solid fa-envelope"></i>

            Messages

        </a>

    </div>


    <?php if (function_exists('display_alerts')): ?>

        <?php display_alerts(); ?>

    <?php endif; ?>


    <!-- Notice Form -->

    <div class="card shadow-sm mb-4">

        <div class="card-header">

            <h5 class="mb-0">

                <?= $edit_notice
                    ? 'Edit Notice'
                    : 'Create Notice'; ?>

            </h5>

        </div>

        <div class="card-body">

            <form method="POST"
                  action="notice-save.php">

                <?= csrf_field(); ?>

                <?php if ($edit_notice): ?>

                    <input type="hidden"
                           name="id"
                           value="<?= (int)$edit_notice['id']; ?>">

                <?php endif; ?>


                <div class="mb-3">

                    <label class="form-label">
                        Notice Title
                    </label>

                    <input type="text"
                           name="title"
                           class="form-control"
                           maxlength="200"
                           value="<?= htmlspecialchars(
                               $edit_notice['title'] ?? ''
                           ); ?>"
                           required>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Notice Content
                    </label>

                    <textarea name="content"
                              class="form-control"
                              rows="6"
                              required><?= htmlspecialchars(
                                  $edit_notice['content'] ?? ''
                              ); ?></textarea>

                </div>


                <div class="row">

                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Audience
                        </label>

                        <select name="audience"
                                class="form-select">

                            <option value="all"
                                <?= ($edit_notice['audience'] ?? 'all') === 'all'
                                    ? 'selected'
                                    : ''; ?>>

                                Everyone

                            </option>

                            <option value="students"
                                <?= ($edit_notice['audience'] ?? '') === 'students'
                                    ? 'selected'
                                    : ''; ?>>

                                Students

                            </option>

                            <option value="admin"
                                <?= ($edit_notice['audience'] ?? '') === 'admin'
                                    ? 'selected'
                                    : ''; ?>>

                                Admin

                            </option>

                        </select>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Publish Date
                        </label>

                        <input type="date"
                               name="publish_date"
                               class="form-control"
                               value="<?= htmlspecialchars(
                                   $edit_notice['publish_date']
                                   ?? date('Y-m-d')
                               ); ?>"
                               required>

                    </div>


                    <div class="col-md-4 mb-3">

                        <label class="form-label">
                            Expiry Date
                        </label>

                        <input type="date"
                               name="expiry_date"
                               class="form-control"
                               value="<?= htmlspecialchars(
                                   $edit_notice['expiry_date']
                                   ?? ''
                               ); ?>">

                    </div>

                </div>


                <div class="mb-3">

                    <label class="form-label">
                        Status
                    </label>

                    <select name="status"
                            class="form-select">

                        <option value="draft"
                            <?= ($edit_notice['status'] ?? 'draft') === 'draft'
                                ? 'selected'
                                : ''; ?>>

                            Draft

                        </option>

                        <option value="published"
                            <?= ($edit_notice['status'] ?? '') === 'published'
                                ? 'selected'
                                : ''; ?>>

                            Published

                        </option>

                    </select>

                </div>


                <button class="btn btn-success">

                    <i class="fa-solid fa-save"></i>

                    <?= $edit_notice
                        ? 'Update Notice'
                        : 'Save Notice'; ?>

                </button>


                <?php if ($edit_notice): ?>

                    <a href="notices.php"
                       class="btn btn-secondary">

                        Cancel

                    </a>

                <?php endif; ?>

            </form>

        </div>

    </div>


    <!-- Notice List -->

    <div class="card shadow-sm">

        <div class="card-header">

            <h5 class="mb-0">
                Notice List
            </h5>

        </div>

        <div class="card-body p-0">

            <div class="table-responsive">

                <table class="table table-hover mb-0">

                    <thead>

                        <tr>

                            <th>Title</th>
                            <th>Audience</th>
                            <th>Publish Date</th>
                            <th>Expiry</th>
                            <th>Status</th>
                            <th>Action</th>

                        </tr>

                    </thead>

                    <tbody>

                    <?php if (!$notices): ?>

                        <tr>

                            <td colspan="6"
                                class="text-center py-4">

                                No notices found.

                            </td>

                        </tr>

                    <?php else: ?>

                        <?php foreach ($notices as $notice): ?>

                            <tr>

                                <td>

                                    <strong>

                                        <?= htmlspecialchars(
                                            $notice['title']
                                        ); ?>

                                    </strong>

                                </td>


                                <td>

                                    <?= ucfirst(
                                        htmlspecialchars(
                                            $notice['audience']
                                        )
                                    ); ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $notice['publish_date']
                                    ); ?>

                                </td>


                                <td>

                                    <?= htmlspecialchars(
                                        $notice['expiry_date']
                                        ?? '-'
                                    ); ?>

                                </td>


                                <td>

                                    <?php if (
                                        $notice['status']
                                        === 'published'
                                    ): ?>

                                        <span class="badge bg-success">
                                            Published
                                        </span>

                                    <?php else: ?>

                                        <span class="badge bg-secondary">
                                            Draft
                                        </span>

                                    <?php endif; ?>

                                </td>


                                <td>

                                    <a href="notices.php?edit=<?= (int)$notice['id']; ?>"
                                       class="btn btn-sm btn-outline-primary">

                                        <i class="fa-solid fa-pen"></i>

                                    </a>


                                    <a href="notice-toggle.php?id=<?= (int)$notice['id']; ?>"
                                       class="btn btn-sm btn-outline-warning">

                                        <i class="fa-solid fa-power-off"></i>

                                    </a>


                                    <a href="notice-delete.php?id=<?= (int)$notice['id']; ?>"
                                       class="btn btn-sm btn-outline-danger"
                                       onclick="return confirm('Delete this notice?');">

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