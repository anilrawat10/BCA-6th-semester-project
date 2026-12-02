<?php
/**
 * Gyan Kendra
 * AI Service Configuration
 *
 * Do NOT put secret API keys directly into this file
 * when deploying to production.
 */

// --------------------------------------------------
// AI service
// --------------------------------------------------

define(
    'AI_SERVICE_URL',
    'http://127.0.0.1:5000'
);


// --------------------------------------------------
// AI API timeout
// --------------------------------------------------

define('AI_API_TIMEOUT', 10);


// --------------------------------------------------
// AI endpoints
// --------------------------------------------------

define(
    'AI_PREDICTION_ENDPOINT',
    AI_SERVICE_URL . '/predict-performance'
);

define(
    'AI_RECOMMENDATION_ENDPOINT',
    AI_SERVICE_URL . '/recommend'
);

define(
    'AI_CHATBOT_ENDPOINT',
    AI_SERVICE_URL . '/chatbot'
);


// --------------------------------------------------
// AI configuration
// --------------------------------------------------

define(
    'AI_MODEL_NAME',
    'student_performance_model'
);


// --------------------------------------------------
// AI prediction settings
// --------------------------------------------------

define('AI_MIN_TRAINING_RECORDS', 20);


// --------------------------------------------------
// Development mode
// --------------------------------------------------

define('AI_DEMO_MODE', true);

?>