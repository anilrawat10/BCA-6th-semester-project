<?php

/*
|--------------------------------------------------------------------------
| Payment Gateway Configuration
|--------------------------------------------------------------------------
| Development / Sandbox configuration.
|
| NEVER commit production secret keys to GitHub.
|--------------------------------------------------------------------------
*/


/*
|--------------------------------------------------------------------------
| eSewa
|--------------------------------------------------------------------------
*/

define(
    'ESEWA_PRODUCT_CODE',
    'EPAYTEST'
);

define(
    'ESEWA_SECRET_KEY',
    '8gBm/:&EnhH.1/q'
);

define(
    'ESEWA_PAYMENT_URL',
    'https://rc-epay.esewa.com.np/api/epay/main/v2/form'
);


/*
|--------------------------------------------------------------------------
| Khalti
|--------------------------------------------------------------------------
*/

define(
    'KHALTI_SECRET_KEY',
    'YOUR_KHALTI_TEST_SECRET_KEY'
);

define(
    'KHALTI_API_URL',
    'https://dev.khalti.com/api/v2/'
);


/*
|--------------------------------------------------------------------------
| Application URLs
|--------------------------------------------------------------------------
*/

define(
    'PAYMENT_SUCCESS_URL',
    APP_URL . '/student/esewa-success.php'
);

define(
    'PAYMENT_FAILURE_URL',
    APP_URL . '/student/esewa-failure.php'
);

define(
    'KHALTI_CALLBACK_URL',
    APP_URL . '/student/khalti-callback.php'
);