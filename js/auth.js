/**
 * Auth pages — password visibility toggle, forgot password hint
 */
(function () {
    document.querySelectorAll('[data-password-toggle]').forEach((btn) => {
        const inputId = btn.getAttribute('aria-controls');
        const input = inputId ? document.getElementById(inputId) : btn.closest('.auth-input-wrap')?.querySelector('[data-password-input]');
        if (!input) return;

        btn.addEventListener('click', () => {
            const visible = input.type === 'text';
            input.type = visible ? 'password' : 'text';
            btn.classList.toggle('is-visible', !visible);
            btn.setAttribute('aria-label', visible ? 'Показати пароль' : 'Приховати пароль');
        });
    });

    const forgot = document.getElementById('authForgotPassword');
    if (forgot) {
        forgot.addEventListener('click', (e) => {
            e.preventDefault();
            const msg = 'Відновлення пароля скоро буде доступне. Зверніться до підтримки: info@velcro-games.com';
            if (typeof showNotification === 'function') {
                showNotification(msg, 'success');
            } else {
                alert(msg);
            }
        });
    }
})();
