<?php

if (
    isset($_SESSION['success_message']) &&
    $_SESSION['success_message'] !== ''
):

?>

    <div
        class="alert alert-success alert-dismissible fade show"
        role="alert"
    >

        <i class="fa-solid fa-circle-check me-2"></i>

        <?= htmlspecialchars($_SESSION['success_message']) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

<?php

    unset($_SESSION['success_message']);

endif;


if (
    isset($_SESSION['error_message']) &&
    $_SESSION['error_message'] !== ''
):

?>

    <div
        class="alert alert-danger alert-dismissible fade show"
        role="alert"
    >

        <i class="fa-solid fa-circle-exclamation me-2"></i>

        <?= htmlspecialchars($_SESSION['error_message']) ?>

        <button
            type="button"
            class="btn-close"
            data-bs-dismiss="alert"
        ></button>

    </div>

<?php

    unset($_SESSION['error_message']);

endif;