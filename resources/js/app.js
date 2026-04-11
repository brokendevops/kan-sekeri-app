import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

// ── Dark / Light Tema Yönetimi ──────────────────────────────────────
window.toggleTheme = function () {
    const html = document.documentElement;
    const isDark = html.classList.toggle('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    updateThemeIcons(isDark);
};

function updateThemeIcons(isDark) {
    const sun  = document.getElementById('icon-sun');
    const moon = document.getElementById('icon-moon');
    if (!sun || !moon) return;
    if (isDark) {
        sun.classList.remove('hidden');   // dark modda güneş göster (light'a dön)
        moon.classList.add('hidden');
    } else {
        sun.classList.add('hidden');      // light modda ay göster (dark'a geç)
        moon.classList.remove('hidden');
    }
}

// Sayfa yüklendiğinde ikonu doğru ayarla
document.addEventListener('DOMContentLoaded', () => {
    const isDark = document.documentElement.classList.contains('dark');
    updateThemeIcons(isDark);
});
