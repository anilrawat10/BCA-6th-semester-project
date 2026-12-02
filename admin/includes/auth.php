<?php

require_once __DIR__ . '/../../config/config.php';
require_once __DIR__ . '/../../includes/auth.php';

/**
 * Set a temporary success message.
 */
function set_success_message(string $message): void
{
    $_SESSION['success_message'] = $message;
}


/**
 * Set a temporary error message.
 */
function set_error_message(string $message): void
{
    $_SESSION['error_message'] = $message;
}

require_admin();