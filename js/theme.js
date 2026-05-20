/**
 * Глобальне перемикання теми — Майстерня ігор
 */
(function () {
    var KEY = 'velcro-theme';

    function getTheme() {
        return document.documentElement.classList.contains('dark') ? 'dark' : 'light';
    }

    function setTheme(theme, persist) {
        var root = document.documentElement;
        if (theme === 'dark') {
            root.classList.add('dark');
        } else {
            root.classList.remove('dark');
        }
        root.setAttribute('data-theme', theme);
        if (persist !== false) {
            localStorage.setItem(KEY, theme);
        }
        syncToggleButtons();
    }

    function toggleTheme() {
        setTheme(getTheme() === 'dark' ? 'light' : 'dark');
    }

    function syncToggleButtons() {
        var isDark = getTheme() === 'dark';
        document.querySelectorAll('[data-theme-toggle]').forEach(function (btn) {
            btn.setAttribute('aria-pressed', isDark ? 'true' : 'false');
            btn.setAttribute(
                'aria-label',
                isDark ? 'Увімкнути світлу тему' : 'Увімкнути темну тему'
            );
            var sun = btn.querySelector('.theme-toggle__sun');
            var moon = btn.querySelector('.theme-toggle__moon');
            if (sun) sun.classList.toggle('is-active', !isDark);
            if (moon) moon.classList.toggle('is-active', isDark);
        });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('[data-theme-toggle]');
        if (!btn) return;
        e.preventDefault();
        var icon = btn.querySelector('.theme-toggle__icon');
        if (icon) {
            icon.classList.add('is-spinning');
            setTimeout(function () {
                icon.classList.remove('is-spinning');
            }, 450);
        }
        toggleTheme();
    });

    if (window.matchMedia) {
        window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', function (e) {
            if (localStorage.getItem(KEY)) return;
            setTheme(e.matches ? 'dark' : 'light', false);
        });
    }

    document.addEventListener('DOMContentLoaded', syncToggleButtons);
    syncToggleButtons();

    window.VelcroTheme = { getTheme: getTheme, setTheme: setTheme, toggleTheme: toggleTheme };
})();
