<?php

require_once '../../config/config.php';
require_once '../includes/auth.php';

require_student();

$_SESSION['error'] =
    'eSewa payment was cancelled or failed.';

header(
    'Location: ../payment-history.php'
);

exit;