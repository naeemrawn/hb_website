<footer class="bg-white dark:bg-gray-900 shadow-inner mt-16 transition-theme">
    <div class="max-w-7xl mx-auto px-6 py-8 flex flex-col md:flex-row justify-between items-center">
        <div class="mb-4 md:mb-0">
            <h2 class="text-xl font-bold text-blue-600 hover:text-blue-500 transition-colors">
                <?= $brand ?>
            </h2>
            <p class="text-gray-600 dark:text-gray-400 mt-1 text-sm">
                &copy; <?= date("Y") ?> <?= $brand ?>. All rights reserved.
            </p>
        </div>

        <nav class="flex space-x-4 text-gray-700 dark:text-gray-300 font-medium text-sm">
            <a href="home.php" class="hover:text-blue-500 transition-colors">Home</a>
            <a href="about.php" class="hover:text-blue-500 transition-colors">About</a>
            <a href="contact.php" class="hover:text-blue-500 transition-colors">Contact</a>
            <a href="privacy.php" class="hover:text-blue-500 transition-colors">Privacy Policy</a>
        </nav>

        <div class="flex space-x-3 mt-4 md:mt-0">
            <!-- Facebook -->
            <a href="#" class="text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors" aria-label="Facebook">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" role="img">
                    <path d="M22 12c0-5.522-4.478-10-10-10S2 6.478 2 12c0 4.991 3.657 9.128 8.438 9.878v-6.988H7.898v-2.89h2.54V9.797c0-2.507 1.492-3.89 3.777-3.89 1.094 0 2.238.195 2.238.195v2.46h-1.26c-1.242 0-1.63.772-1.63 1.562v1.874h2.773l-.443 2.89h-2.33v6.988C18.343 21.128 22 16.991 22 12z"/>
                </svg>
            </a>
            <!-- Twitter -->
            <a href="#" class="text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors" aria-label="Twitter">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" role="img">
                    <path d="M22.162 5.656c-.793.352-1.645.588-2.538.694a4.48 4.48 0 001.964-2.47 8.928 8.928 0 01-2.834 1.083 4.464 4.464 0 00-7.605 4.072 12.667 12.667 0 01-9.2-4.664 4.467 4.467 0 001.38 5.951 4.443 4.443 0 01-2.02-.558v.056a4.466 4.466 0 003.577 4.375 4.48 4.48 0 01-2.013.077 4.468 4.468 0 004.17 3.1A8.944 8.944 0 012 19.54a12.607 12.607 0 006.846 2.004c8.21 0 12.701-6.805 12.701-12.701 0-.194-.004-.388-.013-.58a9.067 9.067 0 002.236-2.307z"/>
                </svg>
            </a>
            <!-- Instagram -->
            <a href="#" class="text-gray-700 dark:text-gray-300 hover:text-blue-500 transition-colors" aria-label="Instagram">
                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24" role="img">
                    <path d="M12 2.163c3.204 0 3.584.012 4.85.07 1.17.054 1.968.24 2.427.403a4.92 4.92 0 011.675 1.093 4.922 4.922 0 011.093 1.675c.163.459.35 1.257.403 2.427.058 1.266.07 1.646.07 4.85s-.012 3.584-.07 4.85c-.054 1.17-.24 1.968-.403 2.427a4.92 4.92 0 01-1.093 1.675 4.92 4.92 0 01-1.675 1.093c-.459.163-1.257.35-2.427.403-1.266.058-1.646.07-4.85.07s-3.584-.012-4.85-.07c-1.17-.054-1.968-.24-2.427-.403a4.922 4.922 0 01-1.675-1.093 4.922 4.922 0 01-1.093-1.675c-.163-.459-.35-1.257-.403-2.427-.058-1.266-.07-1.646-.07-4.85s.012-3.584.07-4.85c.054-1.17.24-1.968.403-2.427a4.922 4.922 0 011.093-1.675 4.92 4.92 0 011.675-1.093c.459-.163 1.257-.35 2.427-.403 1.266-.058 1.646-.07 4.85-.07zm0-2.163C8.756 0 8.333.012 7.052.07 5.773.128 4.902.308 4.117.55a7.097 7.097 0 00-2.565 1.606A7.098 7.098 0 00.55 4.72c-.242.785-.422 1.656-.48 2.935C.012 8.333 0 8.756 0 12s.012 3.667.07 4.948c.058 1.279.238 2.15.48 2.935a7.098 7.098 0 001.002 2.565 7.098 7.098 0 001.606 2.565c.785.242 1.656.422 2.935.48C8.333 23.988 8.756 24 12 24s3.667-.012 4.948-.07c1.279-.058 2.15-.238 2.935-.48a7.098 7.098 0 002.565-1.002 7.098 7.098 0 002.565-1.606c.242-.785.422-1.656.48-2.935.058-1.281.07-1.704.07-4.948s-.012-3.667-.07-4.948c-.058-1.279-.238-2.15-.48-2.935a7.098 7.098 0 00-1.002-2.565 7.098 7.098 0 00-1.606-2.565c-.785-.242-1.656-.422-2.935-.48C15.667.012 15.244 0 12 0z"/>
                    <path d="M12 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zm0 10.162a3.999 3.999 0 110-7.998 3.999 3.999 0 010 7.998zM18.406 4.594a1.44 1.44 0 11-2.88 0 1.44 1.44 0 012.88 0z"/>
                </svg>
            </a>
        </div>
    </div>
</footer>
<script src="/visitor/darkmode.js" defer></script>
</body>
</html>
