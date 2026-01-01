<?php
include "auth.php";
?>


<section class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-100 min-h-screen py-10">

    <!-- Hero Section with Animated Gradient -->
    <section class="relative overflow-hidden rounded-b-3xl mb-12">
        <div class="absolute inset-0 bg-gradient-to-r from-blue-500 via-indigo-600 to-purple-700 animate-gradient-x opacity-80"></div>
        <div class="relative max-w-5xl mx-auto text-center py-24 px-6 md:px-12">
            <h1 class="text-4xl md:text-5xl font-extrabold text-white mb-4 animate-fadeIn">Hey, <?php echo $_SESSION['user_name']; ?> 👋</h1>
            <p class="text-lg md:text-xl text-white mb-6 leading-relaxed animate-fadeIn delay-200">
                Welcome to your personal HB Dashboard. Manage your bookings, view insights, and stay updated with tips and notifications.
            </p>
            <div class="flex flex-col md:flex-row justify-center gap-4 animate-fadeIn delay-400">
                <a href="help.php" class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-200 transition duration-300 transform hover:-translate-y-1 hover:scale-105">
                    Need Help
                </a>
                <a href="feedback.php" class="bg-white text-blue-600 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-200 transition duration-300 transform hover:-translate-y-1 hover:scale-105">
                    Give Feedback
                </a>
            </div>
        </div>
    </section>

    <!-- Quick Action Cards -->
    <div class="max-w-6xl mx-auto px-6 mb-12 grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        <!-- Marriage Hall Booking -->
        <a href="/hb_website/user/marriagehall.php" class="bg-gradient-to-r from-indigo-500 to-indigo-600 hover:from-indigo-600 hover:to-indigo-700 text-white rounded-2xl p-6 shadow-xl flex flex-col items-center justify-center transition duration-500 transform hover:-translate-y-2 hover:shadow-2xl hover:scale-105">
            <img src="/hb_website/uploads/marriagehall.jpg" alt="Hall Icon" class="w-40 h-40 mb-4 rounded-3xl object-cover transition duration-500 hover:scale-110">
            <h3 class="text-2xl font-bold mb-2">Marriage Hall Booking</h3>
            <p class="text-gray-200 text-center">Book the perfect hall for your special day.</p>
        </a>

        <!-- Find Life Partner -->
        <a href="marriage.php" class="bg-gradient-to-r from-pink-500 to-pink-600 hover:from-pink-600 hover:to-pink-700 text-white rounded-2xl p-6 shadow-xl flex flex-col items-center justify-center transition duration-500 transform hover:-translate-y-2 hover:shadow-2xl hover:scale-105">
            <img src="/hb_website/uploads/partner.jpg" alt="Match Icon" class="w-40 h-40 mb-4 rounded-3xl object-cover transition duration-500 hover:scale-110">
            <h3 class="text-2xl font-bold mb-2">Find a Life Partner</h3>
            <p class="text-gray-200 text-center">Browse profiles and connect with potential life partners.</p>
        </a>

        <!-- Tips & Guides -->
        <a href="tips.php" class="bg-gradient-to-r from-green-500 to-teal-600 hover:from-teal-500 hover:to-teal-700 text-white rounded-2xl p-6 shadow-xl flex flex-col items-center justify-center transition duration-500 transform hover:-translate-y-2 hover:shadow-2xl hover:scale-105">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 20l9-5-9-5-9 5 9 5z" />
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 12V4l9 5-9 5-9-5 9-5z" />
            </svg>
            <h3 class="text-2xl font-bold mb-2">Tips & Guides</h3>
            <p class="text-gray-200 text-center">Learn tips for the perfect wedding and matchmaking.</p>
        </a>
    </div>

    <!-- Statistics Section -->
    <div class="max-w-6xl mx-auto px-6 mb-12 grid sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl hover:shadow-2xl transition transform hover:-translate-y-1 hover:scale-105">
            <h4 class="text-xl font-bold mb-2">Total Bookings</h4>
            <p class="text-3xl font-extrabold text-indigo-600">24</p>
            <p class="text-gray-500 dark:text-gray-300">This Month</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl hover:shadow-2xl transition transform hover:-translate-y-1 hover:scale-105">
            <h4 class="text-xl font-bold mb-2">Active Partners</h4>
            <p class="text-3xl font-extrabold text-pink-500">12</p>
            <p class="text-gray-500 dark:text-gray-300">Currently Online</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl hover:shadow-2xl transition transform hover:-translate-y-1 hover:scale-105">
            <h4 class="text-xl font-bold mb-2">Upcoming Events</h4>
            <p class="text-3xl font-extrabold text-green-500">5</p>
            <p class="text-gray-500 dark:text-gray-300">Scheduled</p>
        </div>
        <div class="bg-white dark:bg-gray-800 rounded-2xl p-6 shadow-xl hover:shadow-2xl transition transform hover:-translate-y-1 hover:scale-105">
            <h4 class="text-xl font-bold mb-2">Notifications</h4>
            <p class="text-3xl font-extrabold text-yellow-500">7</p>
            <p class="text-gray-500 dark:text-gray-300">Unread</p>
        </div>
    </div>

    <!-- Latest Bookings Table -->
    <div class="max-w-6xl mx-auto px-6 mb-12 overflow-x-auto">
        <h2 class="text-2xl font-bold mb-4">Latest Bookings</h2>
        <table class="min-w-full bg-white dark:bg-gray-800 rounded-2xl shadow-lg">
            <thead>
                <tr class="bg-indigo-500 text-white">
                    <th class="py-3 px-6 text-left">Booking ID</th>
                    <th class="py-3 px-6 text-left">User</th>
                    <th class="py-3 px-6 text-left">Hall</th>
                    <th class="py-3 px-6 text-left">Date</th>
                    <th class="py-3 px-6 text-left">Status</th>
                </tr>
            </thead>
            <tbody>
                <tr class="border-b dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <td class="py-3 px-6">#1021</td>
                    <td class="py-3 px-6">Ali Raza</td>
                    <td class="py-3 px-6">Royal Banquet</td>
                    <td class="py-3 px-6">2026-01-15</td>
                    <td class="py-3 px-6"><span class="bg-green-200 text-green-800 px-2 py-1 rounded-full text-sm">Confirmed</span></td>
                </tr>
                <tr class="border-b dark:border-gray-700 hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    <td class="py-3 px-6">#1022</td>
                    <td class="py-3 px-6">Sana Ahmed</td>
                    <td class="py-3 px-6">Royal Banquet</td>
                    <td class="py-3 px-6">2026-01-20</td>
                    <td class="py-3 px-6"><span class="bg-yellow-200 text-yellow-800 px-2 py-1 rounded-full text-sm">Pending</span></td>
                </tr>
            </tbody>
        </table>
    </div>

    <!-- Floating WhatsApp Support -->
    <a href="https://wa.me/923419908694?text=Hello%2C%20I%20need%20help%20with%20HB%20dashboard"  
       target="_blank" 
       class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg flex items-center justify-center z-50 transition transform hover:scale-110">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20.52 3.48a11.82 11.82 0 0 0-16.74 0c-4.65 4.64-4.65 12.18 0 16.82L3 21l3.73-.98a11.81 11.81 0 0 0 13.79-16.54zM12 20c-2.95 0-5.67-1.15-7.73-3.21a10.88 10.88 0 0 1 0-15.42 10.88 10.88 0 0 1 15.42 0 10.88 10.88 0 0 1 0 15.42A10.88 10.88 0 0 1 12 20zm5.52-7.48c-.25-.13-1.47-.72-1.7-.8-.23-.08-.4-.13-.57.13-.17.26-.66.8-.81.97-.15.17-.3.19-.55.06-.25-.13-1.05-.39-2-1.24-.74-.66-1.24-1.48-1.39-1.73-.15-.25-.02-.38.11-.5.11-.11.25-.28.38-.42.13-.13.17-.23.25-.38.08-.13.04-.25-.02-.38-.06-.13-.57-1.38-.78-1.9-.21-.5-.43-.43-.57-.44-.15-.01-.32-.01-.5-.01s-.38.06-.58.28c-.2.22-.77.75-.77 1.83s.79 2.12.9 2.27c.11.15 1.56 2.38 3.78 3.33 2.22.94 2.22.63 2.62.59.4-.04 1.28-.52 1.46-1.02.18-.5.18-.93.13-1.02-.05-.09-.2-.13-.45-.25z"/>
        </svg>
    </a>

</section>

<?php include("user_footer.php"); ?>

<!-- Tailwind Gradient Animation -->
<style>
@keyframes gradient-x {
    0% {background-position: 0% 50%;}
    50% {background-position: 100% 50%;}
    100% {background-position: 0% 50%;}
}
.animate-gradient-x {
    background-size: 200% 200%;
    animation: gradient-x 8s ease infinite;
}
@keyframes fadeIn {
    from {opacity: 0; transform: translateY(20px);}
    to {opacity: 1; transform: translateY(0);}
}
.animate-fadeIn { animation: fadeIn 1s forwards; }
.animate-fadeIn.delay-200 { animation-delay: 0.2s; }
.animate-fadeIn.delay-400 { animation-delay: 0.4s; }
</style>
