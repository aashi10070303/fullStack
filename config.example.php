<?php
// Copy this file to config.php and fill in your own database credentials.

if (PHP_SAPI === 'cli-server') {
    // Local PHP server connected through the SSH tunnel above.
    $host = '127.0.0.1;port=3307';
} else {
    // College server.
    $host = 'localhost';
}

$db = 'YOUR_DATABASE_NAME';
$user = 'YOUR_DATABASE_USERNAME';
$pass = 'YOUR_DATABASE_PASSWORD';
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
