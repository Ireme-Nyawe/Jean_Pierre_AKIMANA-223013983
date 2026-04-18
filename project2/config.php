<?php
$DB_HOST = 'db';
$DB_NAME = 'webappdb';
$DB_USER = 'webuser';
$DB_PASS = 'webpass';

$conn = mysqli_connect($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if (!$conn) {
    die('Database connection failed: ' . mysqli_connect_error());
}
mysqli_set_charset($conn, 'utf8mb4');
?>