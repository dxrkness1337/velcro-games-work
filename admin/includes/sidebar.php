<?php
/** @var string $adminNavActive */
$adminNavActive = $adminNavActive ?? '';

$navItems = [
    ['id' => 'dashboard', 'href' => 'dashboard.php', 'label' => 'Дашборд'],
    ['id' => 'add_product', 'href' => 'add_product.php', 'label' => 'Додати товар'],
    ['id' => 'manage_products', 'href' => 'manage_products.php', 'label' => 'Товари'],
    ['id' => 'manage_orders', 'href' => 'manage_orders.php', 'label' => 'Замовлення'],
];
?>
<aside class="admin-sidebar">
    <div class="admin-sidebar__brand">
        <span class="admin-sidebar__logo" aria-hidden="true">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg>
        </span>
        <span class="admin-sidebar__title">Майстерня ігор</span>
        <span class="admin-sidebar__subtitle">Адмін-панель</span>
    </div>

    <div class="admin-sidebar__theme">
        <span class="admin-sidebar__theme-label">Тема</span>
        <?php include __DIR__ . '/../../includes/theme_toggle.php'; ?>
    </div>

    <nav class="admin-nav" aria-label="Адмін-меню">
        <ul class="admin-nav__list">
            <?php foreach ($navItems as $item): ?>
            <li>
                <a href="<?php echo htmlspecialchars($item['href']); ?>"
                   class="admin-nav__link<?php echo $adminNavActive === $item['id'] ? ' is-active' : ''; ?>">
                    <?php if ($item['id'] === 'dashboard'): ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><rect x="3" y="3" width="8" height="8" rx="1"/><rect x="13" y="3" width="8" height="5" rx="1"/><rect x="13" y="12" width="8" height="9" rx="1"/><rect x="3" y="15" width="8" height="6" rx="1"/></svg>
                    <?php elseif ($item['id'] === 'add_product'): ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                    <?php elseif ($item['id'] === 'manage_products'): ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M21 16V8l-9-5-9 5v8l9 5 9-5z"/><path d="M12 4v16"/></svg>
                    <?php else: ?>
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                    <?php endif; ?>
                    <span><?php echo htmlspecialchars($item['label']); ?></span>
                </a>
            </li>
            <?php endforeach; ?>
        </ul>

        <ul class="admin-nav__list admin-nav__list--footer">
            <li>
                <a href="../index.php" class="admin-nav__link">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M3 12l9-9 9 9"/><path d="M5 10v10h14V10"/></svg>
                    <span>На сайт</span>
                </a>
            </li>
            <li>
                <a href="dashboard.php?logout=true" class="admin-nav__link admin-nav__link--muted">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" aria-hidden="true"><path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/></svg>
                    <span>Вийти</span>
                </a>
            </li>
        </ul>
    </nav>
</aside>
