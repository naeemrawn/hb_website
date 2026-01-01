<?php
include "auth.php";
?>

<section class="max-w-6xl mx-auto px-6 py-12">
    <h2 class="text-3xl font-bold mb-6 text-gray-800 dark:text-gray-100">Find Your Life Partner</h2>
    <p class="text-gray-600 dark:text-gray-300 mb-8">
        Browse profiles and connect with people looking for meaningful relationships.
    </p>

    <!-- Search / Filter Form -->
    <form class="bg-white dark:bg-gray-800 p-6 rounded-2xl shadow-md mb-10 grid md:grid-cols-4 gap-4">
        <input type="text" name="name" placeholder="Name" class="border border-gray-300 dark:border-gray-600 p-3 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100">
        
        <select name="gender" class="border border-gray-300 dark:border-gray-600 p-3 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100">
            <option value="">Select Gender</option>
            <option value="Male">Male</option>
            <option value="Female">Female</option>
        </select>
        
        <input type="number" name="age_min" placeholder="Min Age" class="border border-gray-300 dark:border-gray-600 p-3 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100">
        
        <input type="number" name="age_max" placeholder="Max Age" class="border border-gray-300 dark:border-gray-600 p-3 rounded-lg w-full focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100">
        
        <button type="submit" class="col-span-4 md:col-span-1 bg-indigo-600 text-white py-3 rounded-lg hover:bg-indigo-700 transition transform hover:scale-105">
            Search
        </button>
    </form>

    <!-- Profiles Grid -->
    <div class="grid md:grid-cols-3 gap-6">

        <!-- Profile Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-5 hover:shadow-xl transition transform hover:-translate-y-1">
            <img src="images/profile1.jpg" class="rounded-lg mb-4 w-full object-cover h-52" alt="Profile Picture">
            <h4 class="text-lg font-bold text-gray-800 dark:text-gray-100">Ali Khan, 28</h4>
            <p class="text-gray-600 dark:text-gray-300">Gender: Male</p>
            <p class="text-gray-600 dark:text-gray-300 mb-3">Location: Lahore</p>
            <span class="inline-block bg-green-500 text-white text-xs px-2 py-1 rounded-full mb-2">Verified</span>
            <a href="profile.php?id=1" class="block text-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition transform hover:scale-105">
                View Profile
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-5 hover:shadow-xl transition transform hover:-translate-y-1">
            <img src="images/profile2.jpg" class="rounded-lg mb-4 w-full object-cover h-52" alt="Profile Picture">
            <h4 class="text-lg font-bold text-gray-800 dark:text-gray-100">Sara Ahmed, 25</h4>
            <p class="text-gray-600 dark:text-gray-300">Gender: Female</p>
            <p class="text-gray-600 dark:text-gray-300 mb-3">Location: Islamabad</p>
            <span class="inline-block bg-green-500 text-white text-xs px-2 py-1 rounded-full mb-2">Online</span>
            <a href="profile.php?id=2" class="block text-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition transform hover:scale-105">
                View Profile
            </a>
        </div>

        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-5 hover:shadow-xl transition transform hover:-translate-y-1">
            <img src="images/profile3.jpg" class="rounded-lg mb-4 w-full object-cover h-52" alt="Profile Picture">
            <h4 class="text-lg font-bold text-gray-800 dark:text-gray-100">Usman Riaz, 30</h4>
            <p class="text-gray-600 dark:text-gray-300">Gender: Male</p>
            <p class="text-gray-600 dark:text-gray-300 mb-3">Location: Karachi</p>
            <span class="inline-block bg-green-500 text-white text-xs px-2 py-1 rounded-full mb-2">Verified</span>
            <a href="profile.php?id=3" class="block text-center px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition transform hover:scale-105">
                View Profile
            </a>
        </div>

    </div>

    <!-- Load More / Pagination -->
    <div class="text-center mt-10">
        <button class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition transform hover:scale-105">
            Load More
        </button>
    </div>
</section>

<?php
include "user_footer.php";
?>
