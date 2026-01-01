<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user_id'])) {
    header("Location: ../visitor/login.php");
    exit;
}

include "../db.php";        // DB
include "user_header.php";  // Header
?>
