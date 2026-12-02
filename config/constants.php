<?php
/**
 * Gyan Kendra
 * Application Constants
 */

// --------------------------------------------------
// Application
// --------------------------------------------------

define('APP_NAME', 'Gyan Kendra');
define('APP_FULL_NAME', 'Gyan Kendra Education Management System');

define('APP_VERSION', '1.0.0');

define(
    'APP_URL',
    'http://localhost/gyan-kendra'
);


// --------------------------------------------------
// User Roles
// --------------------------------------------------

define('ROLE_ADMIN', 'admin');
define('ROLE_STUDENT', 'student');


// --------------------------------------------------
// User Status
// --------------------------------------------------

define('STATUS_ACTIVE', 'active');
define('STATUS_INACTIVE', 'inactive');
define('STATUS_BLOCKED', 'blocked');


// --------------------------------------------------
// Upload directories
// --------------------------------------------------

define(
    'UPLOAD_PATH',
    dirname(__DIR__) . DIRECTORY_SEPARATOR . 'uploads'
);

define(
    'STUDENT_UPLOAD_PATH',
    UPLOAD_PATH . DIRECTORY_SEPARATOR . 'students'
);

define(
    'DOCUMENT_UPLOAD_PATH',
    UPLOAD_PATH . DIRECTORY_SEPARATOR . 'documents'
);

define(
    'ASSIGNMENT_UPLOAD_PATH',
    UPLOAD_PATH . DIRECTORY_SEPARATOR . 'assignments'
);

define(
    'NOTICE_UPLOAD_PATH',
    UPLOAD_PATH . DIRECTORY_SEPARATOR . 'notices'
);


// --------------------------------------------------
// Maximum upload size
// --------------------------------------------------

define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB


// --------------------------------------------------
// Allowed file types
// --------------------------------------------------

define(
    'ALLOWED_DOCUMENT_TYPES',
    [
        'pdf',
        'jpg',
        'jpeg',
        'png',
        'doc',
        'docx'
    ]
);


// --------------------------------------------------
// Pagination
// --------------------------------------------------

define('ITEMS_PER_PAGE', 10);


// --------------------------------------------------
// Attendance thresholds
// --------------------------------------------------

define('ATTENDANCE_NORMAL', 75);
define('ATTENDANCE_WARNING', 60);


// --------------------------------------------------
// Performance score weights
// --------------------------------------------------

define('PERFORMANCE_ATTENDANCE_WEIGHT', 0.30);
define('PERFORMANCE_ASSIGNMENT_WEIGHT', 0.20);
define('PERFORMANCE_EXAM_WEIGHT', 0.50);


// --------------------------------------------------
// Application timezone
// --------------------------------------------------

date_default_timezone_set('Asia/Kathmandu');

?>