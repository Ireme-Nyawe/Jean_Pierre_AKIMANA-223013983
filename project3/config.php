<?php
$DB_HOST = 'db';
$DB_NAME = 'webappdb';
$DB_USER = 'webuser';
$DB_PASS = 'webpass';

$conn = new mysqli($DB_HOST, $DB_USER, $DB_PASS, $DB_NAME);
if ($conn->connect_errno) {
    die('Database connection failed: ' . $conn->connect_error);
}
$conn->set_charset('utf8mb4');
