document.addEventListener('DOMContentLoaded', () => {
    const html = document.documentElement;
    const themeToggle = document.getElementById('themeToggle');

    if (!themeToggle) return;

    // Apply saved theme or system preference immediately
    const savedTheme = localStorage.getItem('theme');
    if (savedTheme === 'dark') {
        html.classList.add('dark');
        themeToggle.innerText = '☀️';
    } else if (savedTheme === 'light') {
        html.classList.remove('dark');
        themeToggle.innerText = '🌙';
    } else if (window.matchMedia('(prefers-color-scheme: dark)').matches) {
        html.classList.add('dark');
        themeToggle.innerText = '☀️';
    } else {
        html.classList.remove('dark');
        themeToggle.innerText = '🌙';
    }

    // Toggle theme on click
    themeToggle.addEventListener('click', () => {
        html.classList.toggle('dark');
        if (html.classList.contains('dark')) {
            localStorage.setItem('theme', 'dark');
            themeToggle.innerText = '☀️';
        } else {
            localStorage.setItem('theme', 'light');
            themeToggle.innerText = '🌙';
        }
    });

    function loadWeather() {
  fetch('/api/weather')
    .then(res => res.json())
    .then(data => {
      document.getElementById('weather').innerText =
        `${data.temp}°C | ${data.condition}`;
    })
    .catch(console.error);
    }

    // first load
    loadWeather();

    // refresh every 2 minutes (120000 ms)
    setInterval(loadWeather, 120000);

});
