<?php
include "auth.php";
?>

<!-- Hero Section -->
<section class="bg-green-500 dark:bg-green-600 text-white py-24 px-6 rounded-b-3xl shadow-lg text-center">
    <h1 class="text-4xl md:text-5xl font-bold mb-4 animate-fadeIn">Need Help, <?php echo $_SESSION['user_name']; ?>?</h1>
    <p class="text-lg md:text-xl mb-6 animate-fadeIn delay-200">
        We're here to guide you through the platform. Browse the FAQs, follow step-by-step tips, or contact our support team directly.
    </p>
    <a href="#faqs" class="inline-block bg-white text-green-600 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100 transition transform hover:scale-105 animate-fadeIn delay-400">
        Explore FAQs
    </a>
</section>

<!-- Intro / Quick Tips -->
<section class="max-w-4xl mx-auto mt-12 px-6">
    <div class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-xl text-gray-800 dark:text-gray-100 space-y-4 animate-fadeIn">
        <h2 class="text-2xl font-bold mb-2">Quick Tips</h2>
        <ul class="list-disc list-inside text-gray-700 dark:text-gray-300 space-y-1">
            <li>Check your profile regularly to keep your information up-to-date.</li>
            <li>Use strong passwords and enable secure login features.</li>
            <li>For marriage hall bookings, always double-check the date and availability.</li>
            <li>Communicate politely and clearly when contacting potential partners.</li>
        </ul>
        <p class="text-sm text-gray-600 dark:text-gray-400 mt-2">
            These tips are designed to make your experience smooth and professional.
        </p>
    </div>
</section>

<!-- FAQs Section -->
<section id="faqs" class="max-w-4xl mx-auto mt-16 px-6">
    <h2 class="text-3xl font-bold mb-8 text-center text-gray-800 dark:text-gray-100 animate-fadeIn">Frequently Asked Questions</h2>

    <div class="space-y-4">
        <?php
        $faqs = [
            ["How do I update my profile?", "Go to 'Settings' in your dashboard, click 'Edit Profile', and update your details. Keeping your info accurate ensures better recommendations."],
            ["How do I reset my password?", "Click 'Forgot Password' on the login page. Follow the steps in the email we send to reset securely."],
            ["How can I contact support?", "Use the contact form or WhatsApp button for instant help. Our team responds promptly during working hours."],
            ["How do I book a marriage hall?", "Navigate to 'Marriage Hall Booking', select a hall, choose the date, and confirm. Always review the booking summary."],
            ["How do I find a life partner?", "Browse profiles, use filters, and send connection requests politely. You can also check our guidance tips for better matches."],
        ];

        foreach($faqs as $faq): ?>
            <div class="bg-white dark:bg-gray-800 p-5 rounded-lg shadow hover:shadow-xl transition transform hover:-translate-y-1 animate-fadeIn">
                <button class="w-full flex justify-between items-center faq-btn text-left focus:outline-none">
                    <span class="text-xl font-semibold text-gray-800 dark:text-gray-100"><?php echo $faq[0]; ?></span>
                    <span class="faq-icon text-2xl text-gray-600 dark:text-gray-300">+</span>
                </button>
                <p class="faq-answer mt-2 hidden text-gray-700 dark:text-gray-300"><?php echo $faq[1]; ?></p>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Contact / Support CTA -->
<section class="max-w-4xl mx-auto mt-16 px-6 text-center animate-fadeIn delay-200">
    <div class="bg-green-500 dark:bg-green-600 text-white p-8 rounded-2xl shadow-lg">
        <h3 class="text-2xl font-bold mb-4">Still need help?</h3>
        <p class="mb-6">Click below to contact our support team directly via WhatsApp or our contact form.</p>
        <a href="contact.php" class="inline-block bg-white text-green-600 font-semibold px-6 py-3 rounded-lg shadow hover:bg-gray-100 transition transform hover:scale-105">Contact Support</a>
        <a href="https://wa.me/923419908694" target="_blank" class="inline-block bg-green-700 text-white font-semibold px-6 py-3 rounded-lg shadow ml-3 hover:bg-green-800 transition transform hover:scale-105">WhatsApp</a>
    </div>
</section>

<!-- JavaScript for toggle -->
<script>
const faqButtons = document.querySelectorAll(".faq-btn");
faqButtons.forEach(btn => {
    btn.addEventListener("click", () => {
        const answer = btn.nextElementSibling;
        const icon = btn.querySelector(".faq-icon");
        answer.classList.toggle("hidden");
        icon.textContent = answer.classList.contains("hidden") ? "+" : "-";
    });
});
</script>

<!-- Animations -->
<style>
@keyframes fadeIn { from {opacity:0; transform:translateY(20px);} to {opacity:1; transform:translateY(0);} }
.animate-fadeIn { animation: fadeIn 1s forwards; }
.animate-fadeIn.delay-200 { animation-delay: 0.2s; }
.animate-fadeIn.delay-400 { animation-delay: 0.4s; }
.animate-fadeIn.delay-600 { animation-delay: 0.6s; }
.animate-fadeIn.delay-800 { animation-delay: 0.8s; }
</style>

<?php include("user_footer.php"); ?>
