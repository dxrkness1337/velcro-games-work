<?php
session_start();
require_once '../php/db.php';
require_once '../php/auth.php';

redirectAdminIfAuthenticated('dashboard.php');

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE username = ?');
    $stmt->execute([$username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user && password_verify($password, $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        if ($user['role'] === 'admin') {
            header('Location: dashboard.php');
            exit;
        }
        $error = 'У вас немає прав адміністратора';
    } else {
        $error = 'Невірне ім\'я користувача або пароль';
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php $assetBase = '../'; include __DIR__ . '/../includes/theme_head_start.php'; ?>
    <title>Вхід — Адмін панель</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="../css/admin-login.css">
    <?php $assetBase = '../'; include __DIR__ . '/../includes/theme_head_end.php'; ?>
</head>
<body class="page-admin-login">
    <?php $themeToggleExtraClass = 'theme-toggle--standalone'; include __DIR__ . '/../includes/theme_toggle.php'; ?>
    <div class="admin-login-decor" aria-hidden="true">
        <span class="admin-login-decor__item admin-login-decor__item--tl">
            <svg width="48" height="48" viewBox="0 0 48 48"><circle cx="24" cy="24" r="20" fill="#f4a5a0" opacity="0.7"/><circle cx="24" cy="24" r="12" fill="#fcd9d5"/></svg>
        </span>
        <span class="admin-login-decor__item admin-login-decor__item--tr">
            <svg width="36" height="36" viewBox="0 0 36 36"><path fill="#a8d4e6" d="M18 2l4 12h12l-10 7 4 12-10-7-10 7 4-12-10-7h12z"/></svg>
        </span>
        <span class="admin-login-decor__item admin-login-decor__item--bl">
            <svg width="64" height="40" viewBox="0 0 64 40"><rect x="4" y="18" width="40" height="16" rx="4" fill="#c4b5fd"/><circle cx="12" cy="34" r="5" fill="#94a3b8"/><circle cx="40" cy="34" r="5" fill="#94a3b8"/><rect x="44" y="14" width="16" height="12" rx="2" fill="#fcd34d"/></svg>
        </span>
        <span class="admin-login-decor__item admin-login-decor__item--br">
            <svg width="40" height="40" viewBox="0 0 40 40"><circle cx="14" cy="14" r="10" fill="#86efac" opacity="0.8"/><circle cx="28" cy="26" r="8" fill="#fde68a"/></svg>
        </span>
        <span class="admin-login-decor__item admin-login-decor__item--mid">
            <svg width="28" height="28" viewBox="0 0 28 28"><path fill="#f9a8d4" d="M14 2l2 8h8l-6.5 5 2.5 8-6-4.5-6 4.5 2.5-8L4 10h8z"/></svg>
        </span>
    </div>

    <div class="admin-login-wrap">
        <article class="admin-login-card">
            <header class="admin-login-card__head">
                <div class="admin-login-card__lock" aria-hidden="true">
                    <svg viewBox="0 0 64 64" fill="none">
                        <rect x="14" y="28" width="36" height="28" rx="6" fill="#e8ddd0" stroke="#c75b4e" stroke-width="2"/>
                        <path d="M22 28V20a10 10 0 0 1 20 0v8" stroke="#c75b4e" stroke-width="3" stroke-linecap="round" fill="#fdf0ed"/>
                        <circle cx="32" cy="42" r="4" fill="#c75b4e"/>
                        <circle cx="20" cy="14" r="3" fill="#fcd34d"/>
                        <circle cx="44" cy="16" r="2.5" fill="#86efac"/>
                        <rect x="38" y="10" width="8" height="6" rx="2" fill="#a8d4e6"/>
                    </svg>
                </div>
                <h1>Вхід в адмін панель</h1>
                <p class="admin-login-card__subtitle">Лише для адміністраторів майстерні</p>
            </header>

            <?php if ($error): ?>
            <div class="admin-login-alert" role="alert"><?php echo htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <form method="POST" class="admin-login-form" novalidate>
                <div class="admin-login-field">
                    <label for="username">Ім'я користувача</label>
                    <div class="admin-login-input-wrap">
                        <span class="admin-login-input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="8" r="4"/><path d="M5 20c0-3.3 3.1-6 7-6s7 2.7 7 6"/></svg>
                        </span>
                        <input type="text" id="username" name="username" class="admin-login-input" placeholder="admin" autocomplete="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                    </div>
                </div>

                <div class="admin-login-field">
                    <div class="admin-login-field__row">
                        <label for="password">Пароль</label>
                        <a href="#" class="admin-login-forgot" id="authForgotPassword">Забули пароль?</a>
                    </div>
                    <div class="admin-login-input-wrap">
                        <span class="admin-login-input-icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                        </span>
                        <input type="password" id="password" name="password" class="admin-login-input admin-login-input--password" data-password-input placeholder="••••••••" autocomplete="current-password" required>
                        <button type="button" class="admin-login-password-toggle" data-password-toggle aria-controls="password" aria-label="Показати пароль">
                            <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                            <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-6 0-10-8-10-8a18.45 18.45 0 0 1 5.06-6.94M9.9 4.24A9.12 9.12 0 0 1 12 4c6 0 10 8 10 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                        </button>
                    </div>
                </div>

                <button type="submit" class="btn-admin-login">Увійти</button>
            </form>

            <p class="admin-login-hint">За замовчуванням: admin / admin123</p>

            <p class="admin-login-footer">
                <a href="../index.php">← Повернутися на сайт</a>
            </p>
        </article>
    </div>

    <script src="../js/theme.js"></script>
    <script src="../js/auth.js"></script>
</body>
</html>
