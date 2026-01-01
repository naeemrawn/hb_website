<?php
include "auth.php";
?>

<section class="min-h-screen bg-gradient-to-br from-gray-100 to-gray-50 dark:from-gray-900 dark:to-gray-800 py-20">
    <div class="max-w-6xl mx-auto px-6 text-center">

        <!-- Page Title -->
        <h2 class="text-4xl md:text-5xl font-bold mb-4 text-gray-800 dark:text-gray-100 animate-fadeIn">Our Services</h2>
        <p class="text-gray-600 dark:text-gray-300 mb-16 text-lg md:text-xl animate-fadeIn delay-200">
            Explore our premium services to make your events unforgettable and connections meaningful.
        </p>

        <!-- Services Grid -->
        <div class="grid md:grid-cols-3 gap-8">
            <!-- Service 1 -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-2xl hover:shadow-xl transition transform hover:-translate-y-2 animate-fadeIn delay-400">
                <div class="flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-indigo-600 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-2 text-indigo-600">Marriage Hall Booking</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Book top-quality marriage halls for your events with ease and convenience.
                </p>
            </div>

            <!-- Service 2 -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-2xl hover:shadow-xl transition transform hover:-translate-y-2 animate-fadeIn delay-600">
                <div class="flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-pink-600 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l6.16-3.422a12.083 12.083 0 01.84 7.846L12 14z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-2 text-pink-600">Find a Life Partner</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Browse profiles and connect with potential life partners securely.
                </p>
            </div>

            <!-- Service 3 -->
            <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-2xl hover:shadow-xl transition transform hover:-translate-y-2 animate-fadeIn delay-800">
                <div class="flex items-center justify-center mb-4">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-green-600 animate-bounce" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3M3 11h18M5 19h14v2H5v-2z" />
                    </svg>
                </div>
                <h3 class="text-2xl font-bold mb-2 text-green-600">Event Planning</h3>
                <p class="text-gray-600 dark:text-gray-300 leading-relaxed">
                    Get tips and assistance for organizing the perfect wedding or event.
                </p>
            </div>
        </div>
    </div>

    <!-- Optional Floating WhatsApp Button -->
    <a href="https://wa.me/923419908694?text=Hello%2C%20I%20want%20to know%20about%20your%20services"  
       target="_blank" 
       class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg flex items-center justify-center z-50 transition transform hover:scale-110 animate-pulse">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20.52 3.48a11.82 11.82 0 0 0-16.74 0c-4.65 4.64-4.65 12.18 0 16.82L3 21l3.73-.98a11.81 11.81 0 0 0 13.79-16.54zM12 20c-2.95 0-5.67-1.15-7.73-3.21a10.88 10.88 0 0 1 0-15.42 10.88 10.88 0 0 1 15.42 0 10.88 10.88 0 0 1 0 15.42A10.88 10.88 0 0 1 12 20zm5.52-7.48c-.25-.13-1.47-.72-1.7-.8-.23-.08-.4-.13-.57.13-.17.26-.66.8-.81.97-.15.17-.3.19-.55.06-.25-.13-1.05-.39-2-1.24-.74-.66-1.24-1.48-1.39-1.73-.15-.25-.02-.38.11-.5.11-.11.25-.28.38-.42.13-.13.17-.23.25-.38.08-.13.04-.25-.02-.38-.06-.13-.57-1.38-.78-1.9-.21-.5-.43-.43-.57-.44-.15-.01-.32-.01-.5-.01s-.38.06-.58.28c-.2.22-.77.75-.77 1.83s.79 2.12.9 2.27c.11.15 1.56 2.38 3.78 3.33 2.22.94 2.22.63 2.62.59.4-.04 1.28-.52 1.46-1.02.18-.5.18-.93.13-1.02-.05-.09-.2-.13-.45-.25z"/>
        </svg>
    </a>
</section>

<!-- Animations -->
<style>
@keyframes fadeIn { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
.animate-fadeIn { animation: fadeIn 1s forwards; }
.animate-fadeIn.delay-200 { animation-delay: 0.2s; }
.animate-fadeIn.delay-400 { animation-delay: 0.4s; }
.animate-fadeIn.delay-600 { animation-delay: 0.6s; }
.animate-fadeIn.delay-800 { animation-delay: 0.8s; }

@keyframes pulse { 0%,100% { transform:scale(1); } 50% { transform:scale(1.1); } }
.animate-pulse { animation: pulse 2s infinite; }
</style>

<?php include("user_footer.php"); ?>
