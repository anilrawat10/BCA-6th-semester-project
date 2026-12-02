<?php

$page_title =
    $page_title ??
    'Page';

$page_subtitle =
    $page_subtitle ??
    '';

?>

<div class="page-header">

    <div>

        <h1 class="page-title">

            <?= htmlspecialchars($page_title) ?>

        </h1>

        <?php if ($page_subtitle !== ''): ?>

            <p class="page-subtitle">

                <?= htmlspecialchars($page_subtitle) ?>

            </p>

        <?php endif; ?>

    </div>


    <?php if (isset($page_action)): ?>

        <div>

            <?= $page_action ?>

        </div>

    <?php endif; ?>

</div>