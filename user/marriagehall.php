<?php 
include "auth.php";
?>

<!-- HERO SECTION -->
<section class="bg-gray-100 dark:bg-gray-900 border-b">
    <div class="max-w-6xl mx-auto px-6 py-14 grid md:grid-cols-2 gap-8 items-center">

        <div>
            <h1 class="text-4xl font-bold mb-4 text-gray-800 dark:text-gray-100">
                Marriage Hall Booking
            </h1>

            <p class="text-gray-600 dark:text-gray-300 mb-6 leading-relaxed">
                Discover all the marriage halls available on our platform in one place. 
                <span class="font-semibold text-indigo-600">HB.</span> helps you preview, book, and select the perfect hall for your event — 
                and if you manage a hall, you can easily add it here and showcase it to thousands of users.
            </p>

            <a href="add_hall.php"
               class="inline-block px-6 py-3 bg-indigo-600 text-white rounded-lg font-semibold shadow
                      hover:bg-indigo-700 transition transform hover:scale-105">
                Add Your Marriage Hall
            </a>
        </div>

        <div class="hidden md:block">
            <img src="/hb_website/uploads/marriage_hall.jpg" 
                 class="rounded-2xl shadow-lg h-80 w-full object-cover"
                 alt="Marriage Hall Preview">
        </div>

    </div>
</section>

<!-- HALL PREVIEW SECTION -->
<section class="max-w-6xl mx-auto px-6 py-12">
    <h2 class="text-3xl text-center font-bold mb-6 text-gray-800 dark:text-gray-100">Featured Marriage Halls</h2>

    <p class="text-center text-gray-500 dark:text-gray-300 mb-8">
        Explore a selection of our featured marriage halls. Click <a class="text-indigo-400 hover:text-indigo-600 font-semibold" href="help.php">"View Hall Details"</a> to see more information.
    </p>

    <div class="grid md:grid-cols-3 gap-6">

        <!-- Hall Card -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-lg p-4 hover:shadow-2xl transition transform hover:-translate-y-1">
            <img src="/hb_website/uploads/marriagehall.jpg" class="rounded-lg mb-3 w-full h-48 object-cover" alt="Royal Palace Hall">
            
            <div class="flex justify-between items-center mb-2">
                <h4 class="text-lg font-bold text-gray-800 dark:text-gray-100">Royal Palace Hall</h4>
                <span class="bg-green-500 text-white text-xs px-2 py-1 rounded-full">Premium</span>
            </div>

            <p class="text-gray-600 dark:text-gray-300">Capacity: 900 Guests</p>
            <p class="font-semibold text-indigo-600 mb-3">Starting from PKR 80,000</p>

            <div class="flex gap-2">
                <a href="hall_details.php?id=1" class="flex-1 py-2 rounded text-white bg-indigo-600 hover:bg-indigo-700 text-center font-semibold transition">
                    View Details
                </a>
                <a href="book_hall.php?id=1" class="flex-1 py-2 rounded text-indigo-600 dark:text-indigo-400 bg-indigo-100 dark:bg-gray-700 hover:bg-indigo-200 text-center font-semibold transition">
                    Book Now
                </a>
            </div>
        </div>

        <!-- Add more hall cards dynamically as needed -->

    </div>

    <!-- Load More Button -->
    <div class="text-center mt-10">
        <button class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition transform hover:scale-105">
            Load More Halls
        </button>
    </div>
</section>

<?php 
include "user_footer.php"; 
?>
