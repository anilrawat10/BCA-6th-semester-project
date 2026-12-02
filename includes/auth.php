<?php

require_once __DIR__ . '/../config/config.php';

/**
 * Check whether a user is logged in.
 */
function is_logged_in(): bool
{
    return isset($_SESSION['user_id'], $_SESSION['user_role']);
}

/**
 * Get logged-in user ID.
 */
function current_user_id(): ?int
{
    return isset($_SESSION['user_id'])
        ? (int) $_SESSION['user_id']
        : null;
}

/**
 * Get logged-in user's role.
 */
function current_user_role(): ?string
{
    return $_SESSION['user_role'] ?? null;
}

/**
 * Get logged-in user's email.
 */
function current_user_email(): ?string
{
    return $_SESSION['user_email'] ?? null;
}

/**
 * Get logged-in user's name.
 */
function current_user_name(): ?string
{
    return $_SESSION['user_name'] ?? null;
}

/**
 * Require login.
 */
function require_login(): void
{
    if (!is_logged_in()) {
        header('Location: ../login.php');
        exit;
    }
}

/**
 * Require admin role.
 */
function require_admin(): void
{
    require_login();

    if (current_user_role() !== ROLE_ADMIN) {
        http_response_code(403);
        exit('403 Forbidden - Admin access required.');
    }
}

/**
 * Require student role.
 */
function require_student(): void
{
    require_login();

    if (current_user_role() !== ROLE_STUDENT) {
        http_response_code(403);
        exit('403 Forbidden - Student access required.');
    }
}

/**
 * Redirect logged-in users to their dashboard.
 */
function redirect_to_dashboard(): void
{
    if (!is_logged_in()) {
        header('Location: login.php');
        exit;
    }

    if (current_user_role() === ROLE_ADMIN) {
        header('Location: admin/dashboard.php');
        exit;
    }

    if (current_user_role() === ROLE_STUDENT) {
        header('Location: student/dashboard.php');
        exit;
    }

    session_unset();
    session_destroy();

    header('Location: login.php');
    exit;
}

/**
 * Store authenticated user information in session.
 */
function login_user(array $user): void
{
    session_regenerate_id(true);

    $_SESSION['user_id'] = (int) $user['id'];
    $_SESSION['user_email'] = $user['email'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_name'] = $user['name'];

    $_SESSION['login_time'] = time();
}

/**
 * Log the user out.
 */
function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {

        $params = session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'] ?? '',
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}