<?php include("header.php"); ?>

<main class="bg-gray-50 dark:bg-gray-900 text-gray-900 dark:text-gray-100">

    <!-- Hero Section -->
    <section class="relative bg-gradient-to-r from-blue-600 to-indigo-600 dark:from-gray-900 dark:to-gray-800 text-white py-20 px-6 text-center rounded-b-3xl shadow-lg mb-16">

        <h1 class="text-5xl md:text-6xl font-extrabold mb-6">
            Welcome to <span class="text-yellow-400"><?= $brand ?></span>
        </h1>
        <p class="text-lg md:text-xl max-w-2xl mx-auto mb-8">
            A modern, secure, and professional platform built with PHP & Tailwind CSS. Experience seamless user management and responsive design.
        </p>
        <div class="flex justify-center space-x-8">
            <a href="register.php"
                class="bg-yellow-400 text-gray-900 font-semibold px-8 py-3 rounded-full shadow-lg hover:bg-yellow-500 transition-all">
                Get Started
            </a>

            <a href="login.php"
                class="bg-white text-gray-900 font-semibold px-8 py-3 rounded-full shadow-lg hover:bg-gray-200 dark:bg-gray-700 dark:text-white dark:hover:bg-gray-600 transition-all">
                Login
            </a>
        </div>

    </section>

    <!-- Features Section -->
    <section class="max-w-7xl mx-auto px-6 py-16 grid grid-cols-1 md:grid-cols-3 gap-8 text-center">

        <div class="p-8 bg-white dark:bg-gray-800 rounded-xl shadow hover:shadow-xl transition-shadow">
            <div class="mb-4 text-blue-600 text-4xl">
                🔒
            </div>
            <h3 class="text-2xl font-bold mb-2">Secure Login</h3>
            <p class="text-gray-600 dark:text-gray-300">Advanced password hashing and authentication to protect your data.</p>
        </div>

        <div class="p-8 bg-white dark:bg-gray-800 rounded-xl shadow hover:shadow-xl transition-shadow">
            <div class="mb-4 text-blue-600 text-4xl">
                🎨
            </div>
            <h3 class="text-2xl font-bold mb-2">Professional Design</h3>
            <p class="text-gray-600 dark:text-gray-300">Clean, modern UI with Tailwind CSS that adapts to all devices.</p>
        </div>

        <div class="p-8 bg-white dark:bg-gray-800 rounded-xl shadow hover:shadow-xl transition-shadow">
            <div class="mb-4 text-blue-600 text-4xl">
                ⚡
            </div>
            <h3 class="text-2xl font-bold mb-2">User Friendly</h3>
            <p class="text-gray-600 dark:text-gray-300">Easy registration, login, and profile management with intuitive navigation.</p>
        </div>
    </section>

    <!-- Call to Action Banner -->
    <section class="bg-gradient-to-r from-gray-200 to-gray-300 dark:from-gray-800 dark:to-gray-900 text-gray-900 dark:text-white py-12 px-6 rounded-xl text-center shadow-inner mt-12">
        <h2 class="text-3xl font-bold mb-4">Ready to join <?= $brand ?>?</h2>
        <p class="mb-6 text-gray-700 dark:text-gray-300">Sign up now and experience the secure and modern platform everyone is talking about.</p>
        <a href="register.php" class="bg-blue-600 text-white px-6 py-3 rounded-full shadow-lg hover:bg-blue-700 transition-colors font-semibold">
            Get Started Today
        </a>
    </section>

</main>

<?php include("footer.php"); ?>
