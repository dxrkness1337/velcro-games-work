<?php
/** @var int $cartCount */
/** @var string $navActive — index|catalog|order|cart */
$navActive = $navActive ?? '';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . '/../php/auth.php';

$isLoggedIn = isLoggedIn();
$isAdminUser = isAdmin();
$cartCount = $cartCount ?? (isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0);
?>
<div class="top-bar"></div>
<header class="site-header">
    <nav class="navbar">
        <div class="container navbar-row">
            <a href="index.php" class="logo">
                <span class="logo-mark" aria-hidden="true">
                    <svg viewBox="0 0 32 32" fill="none"><rect x="4" y="8" width="24" height="16" rx="4" fill="currentColor" opacity="0.15"/><path d="M10 14h4v4h-4zM18 14h4v4h-4z" fill="currentColor"/></svg>
                </span>
                <span class="logo-text"><strong>Майстерня</strong> ігор</span>
            </a>
            <form class="search-bar search-bar--inline" action="catalog.php" method="get" role="search">
                <?php if (!empty($category)): ?>
                <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                <?php endif; ?>
                <input type="search" name="q" value="<?php echo htmlspecialchars($searchQuery ?? ''); ?>" placeholder="Пошук товарів..." class="search-input" aria-label="Пошук товарів">
                <button type="submit" class="search-icon-btn" aria-label="Шукати">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3-3"/></svg>
                </button>
            </form>
            <div class="nav-icons">
                <a href="<?php echo $isLoggedIn ? 'favorites.php' : 'login.php'; ?>" class="nav-icon" aria-label="Обране">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M12 20.5l-1.45-1.32C5.4 14.36 2 11.28 2 7.5A4.5 4.5 0 0 1 6.5 3c2.09 0 3.09 1.24 3.5 2.09C10.41 4.24 11.41 3 13.5 3A4.5 4.5 0 0 1 18 7.5c0 3.78-3.4 6.86-8.55 11.68L12 20.5z"/></svg>
                </a>

                <div class="nav-dropdown" data-dropdown>
                    <button type="button" class="nav-icon nav-dropdown__toggle" aria-label="Меню профілю" aria-expanded="false" aria-haspopup="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                    </button>
                    <div class="nav-dropdown__menu z-50" role="menu" style="z-index: 9999;">
                        <?php if (!$isLoggedIn): ?>
                            <a href="login.php" class="nav-dropdown__item" role="menuitem">Увійти</a>
                            <a href="register.php" class="nav-dropdown__item nav-dropdown__item--primary" role="menuitem">Реєстрація</a>
                        <?php elseif ($isAdminUser): ?>
                            <a href="profile.php" class="nav-dropdown__item" role="menuitem">Мій кабінет</a>
                            <a href="/admin/dashboard.php" class="nav-dropdown__item nav-dropdown__item--admin" role="menuitem">
                                <svg class="nav-dropdown__item-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="3"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M4.93 19.07l1.41-1.41M17.66 6.34l1.41-1.41"/></svg>
                                Панель адміністратора
                            </a>
                            <a href="/logout.php" class="nav-dropdown__item nav-dropdown__item--logout" role="menuitem">Вийти</a>
                        <?php else: ?>
                            <a href="profile.php" class="nav-dropdown__item" role="menuitem">Мій кабінет</a>
                            <a href="profile.php#orders" class="nav-dropdown__item" role="menuitem">Історія замовлень</a>
                            <a href="/logout.php" class="nav-dropdown__item nav-dropdown__item--logout" role="menuitem">Вийти</a>
                        <?php endif; ?>
                    </div>
                </div>

                <a href="cart.php" class="nav-icon nav-icon--cart" aria-label="Кошик">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M6 6h15l-1.5 9H8L6 6z"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M6 6L5 3H2"/></svg>
                    <span class="cart-badge" id="cart-count"><?php echo (int)$cartCount; ?></span>
                </a>

                <?php include __DIR__ . '/theme_toggle.php'; ?>
            </div>
        </div>
        <div class="nav-links">
            <div class="container">
                <ul class="nav-menu">
                    <li><a href="index.php" class="<?php echo $navActive === 'index' ? 'active' : ''; ?>">Головна</a></li>
                    <li><a href="catalog.php" class="<?php echo $navActive === 'catalog' ? 'active' : ''; ?>">Каталог</a></li>
                    <li><a href="order.php" class="<?php echo $navActive === 'order' ? 'active' : ''; ?>">Замовити</a></li>
                </ul>
            </div>
        </div>
    </nav>
</header>
