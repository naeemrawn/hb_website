<?php
$host = "127.0.0.1";   // or 127.0.0.1
$user = "root";        // XAMPP default
$pass = "";            // usually empty
$db   = "hb_website";
$port = 3306;          // optional if default

$conn = new mysqli($host, $user, $pass, $db, $port);

if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$conn->set_charset("utf8mb4");
?>
