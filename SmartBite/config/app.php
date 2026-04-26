<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

date_default_timezone_set('Asia/Kolkata');

define('APP_NAME', 'SmartBite');
define('APP_URL', '/SmartBite');
define('CURRENCY', 'INR');
define('CURRENCY_SYMBOL', 'Rs.');
define('TAX_RATE', 0.05);
define('DELIVERY_FEE', 49.00);

