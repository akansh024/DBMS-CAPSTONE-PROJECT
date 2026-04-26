<?php
declare(strict_types=1);

require_once __DIR__ . '/app.php';

$dbHost = '127.0.0.1';
$dbName = 'smartbite';
$dbUser = 'root';
$dbPass = '';

$mysqli = new mysqli($dbHost, $dbUser, $dbPass, $dbName);

if ($mysqli->connect_errno) {
    die('Database connection failed: ' . $mysqli->connect_error);
}

$mysqli->set_charset('utf8mb4');
