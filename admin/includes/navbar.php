<?php

$userName =
    current_user_name() ??
    'User';

$userRole =
    current_user_role() ??
    'user';

$firstLetter =
    strtoupper(
        substr($userName, 0, 1)
    );

?>

<header class="top-navbar">

    <div class="navbar-left">

        <button
            type="button"
            class="sidebar-toggle"
            id="sidebarToggle"
            aria-label="Toggle navigation"
        >
            <i class="fa-solid fa-bars"></i>
        </button>

        <h1 class="navbar-page-title">

            <?= htmlspecialchars($page_title ?? APP_NAME) ?>

        </h1>

    </div>


    <div class="navbar-user">

        <div class="user-avatar">

            <?= htmlspecialchars($firstLetter) ?>

        </div>

        <div class="user-info">

            <span class="user-name">

                <?= htmlspecialchars($userName) ?>

            </span>

            <span class="user-role">

                <?= htmlspecialchars($userRole) ?>

            </span>

        </div>

        <a
            href="<?= $base_path ?? '../' ?>logout.php"
            class="btn btn-sm btn-outline-danger ms-2"
            title="Logout"
        >

            <i class="fa-solid fa-right-from-bracket"></i>

        </a>

    </div>

</header>