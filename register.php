<?php
session_start();
require_once 'php/db.php';

$error = '';
$success = '';
$navActive = '';
$searchQuery = '';
$category = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $email = trim($_POST['email']);

    if (empty($username) || empty($password) || empty($email)) {
        $error = 'Будь ласка, заповніть всі поля';
    } else {
        $stmt = $pdo->prepare('SELECT id FROM users WHERE username = ?');
        $stmt->execute([$username]);
        if ($stmt->fetch()) {
            $error = 'Користувач з таким іменем вже існує';
        } else {
            $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
            $stmt->execute([$email]);
            if ($stmt->fetch()) {
                $error = 'Цей email вже зареєстрований';
            } else {
                $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $pdo->prepare("INSERT INTO users (username, password, email, role) VALUES (?, ?, ?, 'user')");
                if ($stmt->execute([$username, $hashedPassword, $email])) {
                    $success = 'Реєстрація успішна! Тепер ви можете увійти.';
                } else {
                    $error = 'Помилка при реєстрації';
                }
            }
        }
    }
}

$authVisualTagline = 'Приєднуйтесь до родини — створюйте обране та замовляйте ігри в один клік.';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/theme_head_start.php'; ?>
    <title>Реєстрація — Майстерня ігор</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/auth.css">
    <?php include 'includes/theme_head_end.php'; ?>
</head>
<body class="page-auth page-auth--register">
    <?php include 'includes/header.php'; ?>

    <main class="auth-split">
        <?php include 'includes/auth_visual.php'; ?>

        <div class="auth-split__form-col auth-split__form-col--dark-ready">
            <div class="auth-card auth-card--register dark:bg-[#242838]">
                <header class="auth-card__head">
                    <h1>Реєстрація</h1>
                    <p>Створіть новий акаунт за хвилину</p>
                </header>

                <?php if ($error): ?>
                <div class="auth-alert auth-alert--error" role="alert"><?php echo htmlspecialchars($error); ?></div>
                <?php endif; ?>

                <?php if ($success): ?>
                <div class="auth-alert auth-alert--success" role="status"><?php echo htmlspecialchars($success); ?></div>
                <p class="auth-success-actions"><a href="login.php">Перейти до входу →</a></p>
                <?php else: ?>

                <form method="POST" class="auth-form" novalidate>
                    <div class="auth-field">
                        <label for="username" class="dark:text-white">Ім'я користувача</label>
                        <div class="auth-input-wrap">
                            <span class="auth-input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="8" r="4"/><path d="M5 20c0-3.3 3.1-6 7-6s7 2.7 7 6"/></svg>
                            </span>
                            <input type="text" id="username" name="username" class="auth-input" placeholder="Оберіть логін" autocomplete="username" required value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="email" class="dark:text-white">Email</label>
                        <div class="auth-input-wrap">
                            <span class="auth-input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                            </span>
                            <input type="email" id="email" name="email" class="auth-input" placeholder="you@example.com" autocomplete="email" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                        </div>
                    </div>

                    <div class="auth-field">
                        <label for="password" class="dark:text-white">Пароль</label>
                        <div class="auth-input-wrap">
                            <span class="auth-input-icon" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V8a4 4 0 0 1 8 0v3"/></svg>
                            </span>
                            <input type="password" id="password" name="password" class="auth-input auth-input--password" data-password-input placeholder="Мінімум 6 символів" autocomplete="new-password" required minlength="6">
                            <button type="button" class="auth-password-toggle" data-password-toggle aria-controls="password" aria-label="Показати пароль">
                                <svg class="icon-eye" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M2 12s4-7 10-7 10 7 10 7-4 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>
                                <svg class="icon-eye-off" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-6 0-10-8-10-8a18.45 18.45 0 0 1 5.06-6.94M9.9 4.24A9.12 9.12 0 0 1 12 4c6 0 10 8 10 8a18.5 18.5 0 0 1-2.16 3.19"/><line x1="1" y1="1" x2="23" y2="23"/></svg>
                            </button>
                        </div>
                    </div>

                    <button type="submit" class="btn-auth-submit">Зареєструватися</button>
                </form>

                <p class="auth-footer-link">Вже є акаунт? <a href="login.php">Увійти</a></p>
                <?php endif; ?>
            </div>
        </div>
    </main>

    <script src="js/theme.js"></script>
    <script src="js/main.js"></script>
    <script src="js/auth.js"></script>
</body>
</html>
