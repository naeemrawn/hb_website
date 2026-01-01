<?php
include "auth.php";
?>

<!-- About Us Section -->
<section class="min-h-screen bg-gradient-to-r from-gray-100 to-gray-50 dark:from-gray-900 dark:to-gray-800 py-20">
    <div class="max-w-6xl mx-auto px-6">

        <!-- Hero Section (About Page Specific) -->
        <section class="bg-gradient-to-r from-indigo-500 to-purple-600 text-white mb-12 py-24 px-6 rounded-3xl shadow-lg relative overflow-hidden">
            <div class="max-w-4xl mx-auto text-center animate-fadeIn">
                <h1 class="text-4xl md:text-5xl font-bold mb-4">About HB Platform</h1>
                <p class="text-lg md:text-xl mb-6 leading-relaxed">
                    We are committed to connecting people and helping you plan memorable events.  
                    From premium marriage hall bookings to finding your life partner, we make it simple and secure.
                </p>
            </div>
        </section>

        <!-- About Us Info -->
        <div class="text-center mb-12">
            <h2 class="text-3xl md:text-4xl font-bold text-gray-800 dark:text-gray-100 mb-2 animate-fadeIn">Our Mission</h2>
            <p class="text-indigo-600 dark:text-indigo-400 text-lg md:text-xl animate-fadeIn delay-200">
                Connecting People & Planning Memories
            </p>
        </div>

        <!-- Main Content Card -->
        <div class="bg-white dark:bg-gray-700 rounded-2xl shadow-2xl p-10 space-y-6 animate-fadeIn delay-400">
            <p class="text-gray-700 dark:text-gray-200 text-lg md:text-lg leading-relaxed">
                Welcome to <span class="font-semibold text-indigo-600 dark:text-indigo-400">HB Platform</span>! We provide a seamless experience for planning your special day and connecting with life partners.
            </p>
            <p class="text-gray-700 dark:text-gray-200 text-lg md:text-lg leading-relaxed">
                Our platform is built with <span class="font-semibold text-indigo-600 dark:text-indigo-400">simplicity, security, and professionalism</span> in mind. From booking premium halls to browsing trusted profiles, we ensure your journey is smooth.
            </p>
            <p class="text-gray-700 dark:text-gray-200 text-lg md:text-lg leading-relaxed">
                Join our community and make meaningful connections while planning memorable events.
            </p>
        </div>

        <!-- Features Section -->
        <div class="mt-16 grid sm:grid-cols-1 md:grid-cols-3 gap-8">
            <div class="bg-indigo-50 dark:bg-indigo-900 p-6 rounded-xl shadow hover:shadow-xl transition transform hover:-translate-y-2 hover:scale-105 animate-fadeIn">
                <h3 class="text-xl font-semibold text-indigo-700 dark:text-indigo-300 mb-2">Premium Halls</h3>
                <p class="text-gray-700 dark:text-gray-200">Browse and book the finest marriage halls with ease and confidence.</p>
            </div>
            <div class="bg-indigo-50 dark:bg-indigo-900 p-6 rounded-xl shadow hover:shadow-xl transition transform hover:-translate-y-2 hover:scale-105 animate-fadeIn delay-200">
                <h3 class="text-xl font-semibold text-indigo-700 dark:text-indigo-300 mb-2">Secure Connections</h3>
                <p class="text-gray-700 dark:text-gray-200">Connect with trusted individuals looking for meaningful life partnerships.</p>
            </div>
            <div class="bg-indigo-50 dark:bg-indigo-900 p-6 rounded-xl shadow hover:shadow-xl transition transform hover:-translate-y-2 hover:scale-105 animate-fadeIn delay-400">
                <h3 class="text-xl font-semibold text-indigo-700 dark:text-indigo-300 mb-2">Professional Support</h3>
                <p class="text-gray-700 dark:text-gray-200">Our team ensures smooth experiences and timely assistance whenever needed.</p>
            </div>
        </div>

        <!-- Team Members Section -->
        <div class="mt-20">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 dark:text-gray-100 mb-12 animate-fadeIn">Meet Our Team</h2>
            <div class="grid sm:grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Team Member 1 -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition transform hover:-translate-y-2 animate-fadeIn">
                    <img src="/hb_website/uploads/profile_6.jpg" alt="Team Member" class="w-24 h-24 mx-auto rounded-full border-2 border-indigo-500 mb-4 object-cover">
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-1">Ali Raza</h3>
                    <p class="text-gray-600 dark:text-gray-300">Founder & CEO</p>
                </div>
                <!-- Team Member 2 -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition transform hover:-translate-y-2 animate-fadeIn delay-200">
                    <img src="/hb_website/uploads/profile_6.jpg" alt="Team Member" class="w-24 h-24 mx-auto rounded-full border-2 border-indigo-500 mb-4 object-cover">
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-1">Sara Khan</h3>
                    <p class="text-gray-600 dark:text-gray-300">Marketing Lead</p>
                </div>
                <!-- Team Member 3 -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 text-center hover:shadow-2xl transition transform hover:-translate-y-2 animate-fadeIn delay-400">
                    <img src="/hb_website/uploads/profile_6.jpg" alt="Team Member" class="w-24 h-24 mx-auto rounded-full border-2 border-indigo-500 mb-4 object-cover">
                    <h3 class="text-xl font-semibold text-gray-800 dark:text-gray-100 mb-1">Hassan Ali</h3>
                    <p class="text-gray-600 dark:text-gray-300">Technical Lead</p>
                </div>
            </div>
        </div>

        <!-- Testimonials Section -->
        <div class="mt-20 mb-20">
            <h2 class="text-3xl md:text-4xl font-bold text-center text-gray-800 dark:text-gray-100 mb-12 animate-fadeIn">What Our Users Say</h2>
            <div class="grid sm:grid-cols-1 md:grid-cols-2 gap-8">
                <!-- Testimonial 1 -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 hover:shadow-2xl transition transform hover:-translate-y-2 animate-fadeIn">
                    <p class="text-gray-700 dark:text-gray-200 mb-4">“HB Platform made booking a marriage hall so easy! The team was supportive and professional.”</p>
                    <p class="font-semibold text-gray-800 dark:text-gray-100">- Ayesha R.</p>
                </div>
                <!-- Testimonial 2 -->
                <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-6 hover:shadow-2xl transition transform hover:-translate-y-2 animate-fadeIn delay-200">
                    <p class="text-gray-700 dark:text-gray-200 mb-4">“I found my life partner here. The profiles are trustworthy and the platform is secure.”</p>
                    <p class="font-semibold text-gray-800 dark:text-gray-100">- Imran S.</p>
                </div>
            </div>
        </div>

    </div>
</section>

<?php include("user_footer.php"); ?>

<!-- Tailwind Animations -->
<style>
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fadeIn {
    animation: fadeIn 1s forwards;
}
.animate-fadeIn.delay-200 {
    animation-delay: 0.2s;
}
.animate-fadeIn.delay-400 {
    animation-delay: 0.4s;
}
</style>
