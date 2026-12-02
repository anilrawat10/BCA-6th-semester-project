<?php

if (
    session_status()
    === PHP_SESSION_NONE
) {

    $is_https =
        !empty($_SERVER['HTTPS'])
        &&
        $_SERVER['HTTPS'] !== 'off';


    session_set_cookie_params([

        'lifetime' => 0,

        'path' => '/',

        'domain' => '',

        'secure' => $is_https,

        'httponly' => true,

        'samesite' => 'Lax'

    ]);


    session_start();
}


/*
|--------------------------------------------------------------------------
| Session fixation protection
|--------------------------------------------------------------------------
*/

if (
    empty($_SESSION['session_initialized'])
) {

    session_regenerate_id(true);

    $_SESSION[
        'session_initialized'
    ] = true;
}


/*
|--------------------------------------------------------------------------
| Session timeout
|--------------------------------------------------------------------------
*/

$timeout = 1800;


if (
    isset($_SESSION['last_activity'])
    &&
    (
        time()
        -
        $_SESSION['last_activity']
    ) > $timeout
) {

    $_SESSION = [];

    if (
        ini_get('session.use_cookies')
    ) {

        $params =
            session_get_cookie_params();

        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();

    session_start();

    $_SESSION['error'] =
        'Your session expired. Please log in again.';
}


$_SESSION['last_activity'] =
    time();


/*
|--------------------------------------------------------------------------
| CSRF token
|--------------------------------------------------------------------------
*/

if (
    empty($_SESSION['csrf_token'])
) {

    $_SESSION['csrf_token'] =
        bin2hex(
            random_bytes(32)
        );
}


function csrf_token(): string
{
    return $_SESSION['csrf_token'];
}


function verify_csrf_token(
    string $token
): bool {

    return !empty($token)
        &&
        !empty($_SESSION['csrf_token'])
        &&
        hash_equals(
            $_SESSION['csrf_token'],
            $token
        );
}


function csrf_field(): string
{
    return
        '<input type="hidden" ' .
        'name="csrf_token" value="' .
        htmlspecialchars(
            csrf_token(),
            ENT_QUOTES,
            'UTF-8'
        ) .
        '">';
}