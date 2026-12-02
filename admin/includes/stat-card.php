<?php

$stat_title =
    $stat_title ?? '';

$stat_value =
    $stat_value ?? '0';

$stat_icon =
    $stat_icon ?? 'fa-chart-line';

$stat_color =
    $stat_color ?? 'teal';

?>

<div class="stat-card">

    <div class="stat-card-inner">

        <div>

            <div class="stat-label">

                <?= htmlspecialchars($stat_title) ?>

            </div>

            <div class="stat-value">

                <?= htmlspecialchars($stat_value) ?>

            </div>

        </div>


        <div class="stat-icon <?= htmlspecialchars($stat_color) ?>">

            <i class="fa-solid <?= htmlspecialchars($stat_icon) ?>"></i>

        </div>

    </div>

</div>