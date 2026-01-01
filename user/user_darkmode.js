document.addEventListener('DOMContentLoaded', () => {
    const html = document.documentElement;

    // Dark mode toggle buttons
    const themeButtons = Array.from(document.querySelectorAll('.theme-toggle'));
    if (!themeButtons.length) return;

    // Function to update icons
    function updateButtonIcons() {
        const isDark = html.classList.contains('dark');
        themeButtons.forEach(btn => btn.textContent = isDark ? '☀️' : '🌙');
    }

    // Apply saved theme or system preference
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') html.classList.add('dark');
    else if (savedTheme === 'light') html.classList.remove('dark');
    else if (window.matchMedia('(prefers-color-scheme: dark)').matches) html.classList.add('dark');

    updateButtonIcons();

    // Toggle dark mode on click
    themeButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            html.classList.toggle('dark');
            localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
            updateButtonIcons();
        });
    });

    // Mobile menu toggle
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileMenu = document.getElementById('mobileMenu');
    if (mobileMenuBtn && mobileMenu) {
        mobileMenuBtn.addEventListener('click', () => {
            mobileMenu.classList.toggle('hidden');
        });
    }
});

