<?php

/**
 * Escape HTML output.
 */
function e($value): string
{
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES | ENT_SUBSTITUTE,
        'UTF-8'
    );
}


/**
 * Generate CSRF hidden input.
 */
function csrf_input(): string
{
    return '<input type="hidden" name="csrf_token" value="' .
        e(csrf_token()) .
        '">';
}


/**
 * Require POST request.
 */
function require_post(): void
{
    if (
        ($_SERVER['REQUEST_METHOD'] ?? '')
        !== 'POST'
    ) {
        http_response_code(405);
        exit('Method Not Allowed');
    }
}


/**
 * Require authenticated user.
 */
function require_authenticated(): void
{
    if (
        empty($_SESSION['user_id'])
    ) {

        header(
            'Location: ../login.php'
        );

        exit;
    }
}


/**
 * Require admin role.
 */
function security_require_admin(): void
{
    require_authenticated();

    if (
        ($_SESSION['role'] ?? '')
        !== 'admin'
    ) {

        http_response_code(403);

        exit(
            'Access denied.'
        );
    }
}


/**
 * Require student role.
 */
function security_require_student(): void
{
    require_authenticated();

    if (
        ($_SESSION['role'] ?? '')
        !== 'student'
    ) {

        http_response_code(403);

        exit(
            'Access denied.'
        );
    }
}


/**
 * Validate integer ID.
 */
function valid_id($value): ?int
{
    $id = filter_var(
        $value,
        FILTER_VALIDATE_INT
    );

    if (
        $id === false ||
        $id <= 0
    ) {
        return null;
    }

    return $id;
}


/**
 * Prevent open redirects.
 */
function safe_local_redirect(
    string $path
): void {

    /*
     * Only allow relative local paths.
     */

    if (
        $path === '' ||
        str_contains($path, '://') ||
        str_starts_with($path, '//')
    ) {

        $path = 'index.php';
    }


    header(
        'Location: ' . $path
    );

    exit;
}


/**
 * Security headers.
 */
function apply_security_headers(): void
{
    if (
        !SECURITY_HEADERS_ENABLED
    ) {
        return;
    }


    header(
        'X-Content-Type-Options: nosniff'
    );

    header(
        'X-Frame-Options: SAMEORIGIN'
    );

    header(
        'Referrer-Policy: strict-origin-when-cross-origin'
    );

    header(
        'Permissions-Policy:
        camera=(),
        microphone=(),
        geolocation=()'
    );


    /*
     * Basic Content Security Policy.
     *
     * Because the current project uses
     * Bootstrap/Font Awesome/Chart.js
     * from CDNs, those domains are allowed.
     */

    header(
        "Content-Security-Policy: "
        . "default-src 'self'; "
        . "script-src 'self' "
        . "https://cdn.jsdelivr.net "
        . "https://cdnjs.cloudflare.com "
        . "'unsafe-inline'; "
        . "style-src 'self' "
        . "https://cdn.jsdelivr.net "
        . "https://cdnjs.cloudflare.com "
        . "'unsafe-inline'; "
        . "font-src 'self' "
        . "https://cdnjs.cloudflare.com "
        . "https://cdn.jsdelivr.net "
        . "data:; "
        . "img-src 'self' data: blob:; "
        . "connect-src 'self' "
        . "http://127.0.0.1:5000; "
        . "frame-ancestors 'self';"
    );
}