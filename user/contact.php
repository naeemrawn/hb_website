<?php
include "auth.php";
?>

<!-- Success / Error Messages -->
<?php if(isset($_GET['success'])): ?>
    <div class="fixed top-6 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg animate-slideDown z-50">
        ✅ Your message has been sent successfully!
    </div>
<?php endif; ?>

<?php if(isset($_GET['error'])): ?>
    <div class="fixed top-6 left-1/2 transform -translate-x-1/2 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg animate-slideDown z-50">
        ⚠️ Your message is too long. Please write a shorter message (max 50 words).
    </div>
<?php endif; ?>

<section class="min-h-screen bg-gradient-to-br from-gray-100 to-gray-50 dark:from-gray-900 dark:to-gray-800 py-16">
    <div class="max-w-4xl mx-auto px-6">

        <!-- Hero / Introduction -->
        <div class="text-center mb-12 animate-fadeIn">
            <h1 class="text-4xl md:text-5xl font-bold text-gray-800 dark:text-gray-100 mb-4">Get in Touch</h1>
            <p class="text-gray-600 dark:text-gray-300 text-lg md:text-xl leading-relaxed">
                Have questions or need assistance? Fill out the form below or contact us via WhatsApp.
            </p>
        </div>

        <!-- Contact Form -->
        <div class="bg-white dark:bg-gray-800 rounded-2xl shadow-2xl p-8 animate-fadeIn">
            <form class="space-y-6" method="post" action="send_contact.php" id="contactForm">
                <div>
                    <label class="block mb-2 font-medium text-gray-800 dark:text-gray-200">Name</label>
                    <input type="text" name="name" required class="w-full border border-gray-300 dark:border-gray-600 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100 transition duration-300 hover:shadow-md">
                </div>

                <div>
                    <label class="block mb-2 font-medium text-gray-800 dark:text-gray-200">Email</label>
                    <input type="email" name="email" required class="w-full border border-gray-300 dark:border-gray-600 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100 transition duration-300 hover:shadow-md">
                </div>

                <div>
                    <label class="block mb-2 font-medium text-gray-800 dark:text-gray-200">Message</label>
                    <textarea name="message" id="message" rows="5" placeholder="Please write a short understandable message (max 50 words)" required class="w-full border border-gray-300 dark:border-gray-600 p-3 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:text-gray-100 transition duration-300 hover:shadow-md"></textarea>
                    <p id="wordCountMsg" class="text-sm mt-1 text-gray-500 dark:text-gray-400"></p>
                </div>

                <div class="text-center">
                    <button type="submit" class="bg-indigo-600 text-white px-8 py-3 rounded-lg hover:bg-indigo-700 transition duration-300 font-semibold shadow hover:shadow-lg transform hover:-translate-y-1">
                        Send Message
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

<!-- WhatsApp Floating Button with Pulse -->
<a href="https://wa.me/923419908694?text=Hello%2C%20I%20need%20help%20with%20your%20services"  
   target="_blank" 
   class="fixed bottom-6 right-6 bg-green-500 hover:bg-green-600 text-white p-4 rounded-full shadow-lg flex items-center justify-center z-50 transition transform hover:scale-110 animate-pulse">
    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="currentColor" viewBox="0 0 24 24">
        <path d="M20.52 3.48a11.82 11.82 0 0 0-16.74 0c-4.65 4.64-4.65 12.18 0 16.82L3 21l3.73-.98a11.81 11.81 0 0 0 13.79-16.54zM12 20c-2.95 0-5.67-1.15-7.73-3.21a10.88 10.88 0 0 1 0-15.42 10.88 10.88 0 0 1 15.42 0 10.88 10.88 0 0 1 0 15.42A10.88 10.88 0 0 1 12 20zm5.52-7.48c-.25-.13-1.47-.72-1.7-.8-.23-.08-.4-.13-.57.13-.17.26-.66.8-.81.97-.15.17-.3.19-.55.06-.25-.13-1.05-.39-2-1.24-.74-.66-1.24-1.48-1.39-1.73-.15-.25-.02-.38.11-.5.11-.11.25-.28.38-.42.13-.13.17-.23.25-.38.08-.13.04-.25-.02-.38-.06-.13-.57-1.38-.78-1.9-.21-.5-.43-.43-.57-.44-.15-.01-.32-.01-.5-.01s-.38.06-.58.28c-.2.22-.77.75-.77 1.83s.79 2.12.9 2.27c.11.15 1.56 2.38 3.78 3.33 2.22.94 2.22.63 2.62.59.4-.04 1.28-.52 1.46-1.02.18-.5.18-.93.13-1.02-.05-.09-.2-.13-.45-.25z"/>
    </svg>
</a>

<!-- Word Limit Validation Script -->
<script>
const form = document.getElementById("contactForm");
const messageInput = document.getElementById("message");
const wordCountMsg = document.getElementById("wordCountMsg");

messageInput.addEventListener("input", function() {
    const message = messageInput.value.trim();
    const wordCount = message.split(/\s+/).filter(word => word.length > 0).length;
    wordCountMsg.textContent = `${wordCount}/50 words`;
    if(wordCount > 50){
        wordCountMsg.classList.add("text-red-500");
        wordCountMsg.classList.remove("text-gray-500","dark:text-gray-400");
    } else {
        wordCountMsg.classList.remove("text-red-500");
        wordCountMsg.classList.add("text-gray-500","dark:text-gray-400");
    }
});

form.addEventListener("submit", function(e) {
    const message = messageInput.value.trim();
    const wordCount = message.split(/\s+/).filter(word => word.length > 0).length;

    if(wordCount > 50){
        e.preventDefault();
        wordCountMsg.textContent = "❌ Maximum 50 words allowed!";
        wordCountMsg.classList.add("text-red-500");
        messageInput.focus();
    }
});
</script>

<!-- Animations -->
<style>
@keyframes fadeIn { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
.animate-fadeIn { animation: fadeIn 1s forwards; }

@keyframes slideDown { from {opacity:0; transform:translateY(-20px);} to {opacity:1; transform:translateY(0);} }
.animate-slideDown { animation: slideDown 0.8s forwards; }

@keyframes pulse { 0%,100% { transform:scale(1); } 50% { transform:scale(1.1); } }
.animate-pulse { animation: pulse 2s infinite; }
</style>

<?php include("user_footer.php"); ?>
