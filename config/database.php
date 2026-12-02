<?php
/**
 * Gyan Kendra
 * Database Configuration
 *
 * PHP 8+
 * MySQL
 * PDO
 */

// --------------------------------------------------
// Database configuration
// --------------------------------------------------

define('DB_HOST', 'localhost');
define('DB_NAME', 'gyan_kendra');
define('DB_USER', 'root');
define('DB_PASS', '');

// --------------------------------------------------
// PDO connection
// --------------------------------------------------

try {

    $dsn = "mysql:host=" . DB_HOST .
           ";dbname=" . DB_NAME .
           ";charset=utf8mb4";

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);

} catch (PDOException $e) {

    // Log the real error for the developer.
    error_log(
        "Gyan Kendra Database Error: " . $e->getMessage()
    );

    // Never display database details to users.
    http_response_code(500);

    die("Unable to connect to the database. Please try again later.");
}
?>