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


$id = filter_input(
    INPUT_GET,
    'id',
    FILTER_VALIDATE_INT
);


if (!$id) {

    header('Location: notices.php');

    exit;
}


$today = date('Y-m-d');


$stmt = $pdo->prepare("
    SELECT *
    FROM notices
    WHERE id = :id
      AND status = 'published'
      AND audience IN ('all', 'students')
      AND publish_date <= :today
      AND (
          expiry_date IS NULL
          OR expiry_date >= :today
      )
    LIMIT 1
");

$stmt->execute([
    'id' => $id,
    'today' => $today
]);

$notice = $stmt->fetch();


if (!$notice) {

    $_SESSION['error'] =
        'Notice not found.';

    header('Location: notices.php');

    exit;
}


require_once '../includes/header.php';
require_once '../includes/navbar.php';
require_once '../includes/student-sidebar.php';

?>

<div class="main-content">

<div class="container-fluid py-4">

    <a href="notices.php"
       class="btn btn-secondary mb-4">

        <i class="fa-solid fa-arrow-left"></i>

        Back to Notices

    </a>


    <div class="card shadow-sm">

        <div class="card-body">

            <h2 class="fw-bold">

                <?= htmlspecialchars(
                    $notice['title']
                ); ?>

            </h2>

            <div class="text-muted mb-4">

                Published:

                <?= htmlspecialchars(
                    $notice['publish_date']
                ); ?>

            </div>

            <div style="white-space: pre-wrap;">

                <?= htmlspecialchars(
                    $notice['content']
                ); ?>

            </div>

        </div>

    </div>

</div>

</div>

<?php require_once '../includes/footer.php'; ?>