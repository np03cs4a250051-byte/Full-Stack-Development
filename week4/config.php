<?php
if (PHP_SAPI === 'cli-server') {
    // php -S on your computer: through the SSH tunnel
    $host = '127.0.0.1;port=3307';
} else {
    // on the server
    $host = 'localhost';
}
$db   = 'np03cs4a250051';        // your username
$user = 'np03cs4a250051';        // your username
$pass = '2UQGvxVJbhDdzD';         // from your login email
$charset = 'utf8mb4';
$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
