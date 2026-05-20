<?php
/**
 * Спільний футер сайту.
 * @var bool $footerCompact — лише рядок копірайту (без колонок)
 */
if (!defined('SITE_CITY')) {
    require_once __DIR__ . '/../php/site_config.php';
}
$footerCompact = $footerCompact ?? false;
?>
<footer class="site-footer">
    <div class="container">
        <?php if (!$footerCompact): ?>
        <div class="footer-content">
            <div class="footer-section">
                <h3><?php echo htmlspecialchars(SITE_NAME); ?></h3>
                <p>Створюємо якісні ігрові набори для розвитку дітей</p>
            </div>
            <div class="footer-section">
                <h3>Контакти</h3>
                <p>📞 <?php echo htmlspecialchars(SITE_PHONE); ?></p>
                <p>📧 <?php echo htmlspecialchars(SITE_EMAIL); ?></p>
                <p>📍 <?php echo htmlspecialchars(SITE_LOCATION); ?></p>
            </div>
            <div class="footer-section">
                <h3>Посилання</h3>
                <ul>
                    <li><a href="index.php">Головна</a></li>
                    <li><a href="catalog.php">Каталог</a></li>
                    <li><a href="order.php">Замовити</a></li>
                </ul>
            </div>
        </div>
        <?php endif; ?>
        <div class="footer-bottom">
            <p>&copy; <span data-site-year>2026</span> <?php echo htmlspecialchars(SITE_NAME); ?>. Всі права захищені.</p>
        </div>
    </div>
</footer>
