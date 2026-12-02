<?php

require_once '../config/config.php';

if (function_exists('require_student')) {
    require_student();
} else {
    if (
        !isset($_SESSION['user_id']) ||
        ($_SESSION['role'] ?? '') !== 'student'
    ) {
        header('Location: ../login.php');
        exit;
    }
}


$today = date('Y-m-d');


$stmt = $pdo->prepare("
    SELECT *
    FROM notices
    WHERE status = 'published'
      AND audience IN ('all', 'students')
      AND publish_date <= :today
      AND (
          expiry_date IS NULL
          OR expiry_date >= :today
      )
    ORDER BY publish_date DESC, id DESC
");

$stmt->execute([
    'today' => $today
]);

$notices = $stmt->fetchAll();


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <h2 class="fw-bold">

        <i class="fa-solid fa-bullhorn"></i>

        Notices

    </h2>

    <p class="text-muted">
        Latest announcements from Gyan Kendra.
    </p>


    <div class="row">

        <?php if (!$notices): ?>

            <div class="col-12">

                <div class="alert alert-info">

                    No notices available.

                </div>

            </div>

        <?php else: ?>

            <?php foreach ($notices as $notice): ?>

                <div class="col-md-6 mb-4">

                    <div class="card shadow-sm h-100">

                        <div class="card-body">

                            <h5 class="fw-bold">

                                <?= htmlspecialchars(
                                    $notice['title']
                                ); ?>

                            </h5>

                            <small class="text-muted">

                                <i class="fa-regular fa-calendar"></i>

                                <?= htmlspecialchars(
                                    $notice['publish_date']
                                ); ?>

                            </small>

                            <p class="mt-3">

                                <?= htmlspecialchars(
                                    mb_strimwidth(
                                        $notice['content'],
                                        0,
                                        180,
                                        '...'
                                    )
                                ); ?>

                            </p>

                            <a href="notice-view.php?id=<?= (int)$notice['id']; ?>"
                               class="btn btn-sm btn-success">

                                Read More

                            </a>

                        </div>

                    </div>

                </div>

            <?php endforeach; ?>

        <?php endif; ?>

    </div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>