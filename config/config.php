<?php
/**
 * Gyan Kendra
 * Main Configuration Loader
 */

require_once __DIR__ . '/constants.php';

require_once __DIR__ . '/database.php';

require_once __DIR__ . '/session.php';

require_once __DIR__ . '/ai_config.php';

require_once __DIR__ . '/payment.php';

require_once __DIR__ . '/security.php';

require_once __DIR__ .
    '/../includes/security-functions.php';

    apply_security_headers();
?>