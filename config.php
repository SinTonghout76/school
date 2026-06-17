<?php
// ─────────────────────────────────────────────────────
// config.php — Database connection (native mysqli)
// ─────────────────────────────────────────────────────

$host   = 'localhost';
$dbname = 'school_system';
$user   = 'root';
$pass   = 'mysql';

$conn = new mysqli($host, $user, $pass, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");