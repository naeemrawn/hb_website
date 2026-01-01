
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
        }
    </script>
</head>

<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 transition-colors font-sans">

<header class="bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-gray-900 dark:to-gray-800 shadow-md sticky top-0 z-50 transition-shadow">
    <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">

        <!-- Logo -->
        <div class="flex items-center gap-3">
            <img src="/hb_website/hb.png" alt="HB Logo" class="w-10 h-10 rounded-full border-2 border-white dark:border-gray-300">
            <h1 class="text-2xl font-bold tracking-wide text-white">HB.</h1>
        </div>

        <!-- Desktop Navigation -->
        <nav class="hidden md:flex items-center text-white gap-5 font-medium">
            <a href="dashboard.php" class="nav-link">Dashboard</a>
            <a href="profile.php" class="nav-link">Profile</a>
            <a href="about.php" class="nav-link">About</a>
            <a href="contact.php" class="nav-link">Contact</a>
            <a href="services.php" class="nav-link">Services</a>

            <button class="theme-toggle px-3 py-2 rounded-full bg-gray-200 hover:bg-gray-400 dark:bg-gray-700 text-gray-800 dark:text-white transition-colors">
                🌙
            </button>
        </nav>

        <!-- Mobile Hamburger -->
        <div class="md:hidden flex items-center gap-3">
            <button class="theme-toggle px-3 py-2 rounded-full bg-gray-200 hover:bg-gray-400 dark:bg-gray-700 text-gray-800 dark:text-white transition-colors">
                🌙
            </button>
            <button id="mobileMenuBtn" class="focus:outline-none">
                <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                     xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M4 6h16M4 12h16M4 18h16"></path>
                </svg>
            </button>
        </div>
    </div>

    <!-- Mobile Menu -->
    <div id="mobileMenu" class="hidden md:hidden bg-blue-700 dark:bg-gray-900 px-6 py-4 space-y-2 transition-all duration-300">
        <a href="dashboard.php" class="block py-2 text-white hover:underline hover:text-yellow-300 transition-colors">Dashboard</a>
        <a href="profile.php" class="block py-2 text-white hover:underline hover:text-yellow-300 transition-colors">Profile</a>
        <a href="about.php" class="block py-2 text-white hover:underline hover:text-yellow-300 transition-colors">About</a>
        <a href="contact.php" class="block py-2 text-white hover:underline hover:text-yellow-300 transition-colors">Contact</a>
        <a href="services.php" class="block py-2 text-white hover:underline hover:text-yellow-300 transition-colors">Services</a>
    </div>

</header>

<style>
    /* Active link style */
    .nav-link {
        position: relative;
    }
    .nav-link::after {
        content: '';
        position: absolute;
        width: 0%;
        height: 2px;
        bottom: -2px;
        left: 0;
        background-color: #FACC15; /* Yellow underline */
        transition: width 0.3s;
    }
    .nav-link:hover::after, .nav-link.active::after {
        width: 100%;
    }
</style>
