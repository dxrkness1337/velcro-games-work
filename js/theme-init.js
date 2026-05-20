/**
 * Anti-FOUC: застосувати тему до рендеру сторінки.
 * Підключати синхронно в <head> перед CSS.
 */
(function () {
    var KEY = 'velcro-theme';
    var stored = localStorage.getItem(KEY);
    var theme = stored;
    if (theme !== 'light' && theme !== 'dark') {
        theme = window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches
            ? 'dark'
            : 'light';
    }
    var root = document.documentElement;
    if (theme === 'dark') {
        root.classList.add('dark');
    } else {
        root.classList.remove('dark');
    }
    root.setAttribute('data-theme', theme);
})();
