<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$brand = "HB. Website"; // Consistent brand name
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>HB. | Website</title>
    <link rel="icon" href="/hb_website/hb.png" type="image/png">

    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
        darkMode: 'class'
        };
    </script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors font-sans transition-theme">
<header class="bg-white dark:bg-gray-900 shadow-md transition-theme sticky top-0 z-50">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center transition-colors">

        <div class="flex items-center gap-3">
            <img src="/hb_website/hb.png" alt="HB Logo" class="w-10 h-10 rounded-full border-2 border-white dark:border-gray-300">
            <h1 class="text-2xl font-bold tracking-wide">HB.</h1>
        </div>

        <nav class="flex items-center space-x-4 md:space-x-6 text-gray-700 dark:text-gray-200 font-medium">

            <a href="home.php" class="hover:text-blue-500 transition-colors">Home</a>
            <a href="register.php" class="bg-green-500 text-white px-4 py-2 rounded-full hover:bg-green-600 transition-colors">Sign Up</a>
            <a href="login.php" class="bg-blue-500 text-white px-4 py-2 rounded-full hover:bg-blue-600 transition-colors">Login</a>
            <button id="themeToggle"
                    class="px-3 py-2 rounded-full bg-gray-200 hover:bg-gray-400 dark:bg-gray-700 text-gray-800 dark:text-white transition-colors">
                🌙
            </button>
        </nav>
    </div>
</header>

<main class="max-w-7xl mx-auto px-6 py-8 transition-theme">
<!-- Main content here -->

<script src="/hb_website/visitor/darkmode.js" defer></script>
