<?php
session_start();
require_once '../php/db.php';
require_once 'require_admin.php';
require_once 'includes/helpers.php';

if (isset($_GET['logout'])) {
    session_destroy();
    header('Location: login.php');
    exit;
}

$stmt = $pdo->query('SELECT COUNT(*) as total FROM products WHERE is_deleted = 0');
$totalProducts = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $pdo->query('SELECT COUNT(*) as total FROM orders');
$totalOrders = (int)$stmt->fetch(PDO::FETCH_ASSOC)['total'];

$stmt = $pdo->query("SELECT SUM(total_price) as total FROM orders WHERE status = 'completed'");
$totalRevenue = (float)($stmt->fetch(PDO::FETCH_ASSOC)['total'] ?? 0);

$stmt = $pdo->query('SELECT * FROM orders ORDER BY created_at DESC LIMIT 10');
$recentOrders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$adminNavActive = 'dashboard';
$adminPageTitle = 'Дашборд';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <?php include 'includes/head.php'; ?>
</head>
<body class="admin-app">
    <div class="admin-layout">
        <?php include 'includes/sidebar.php'; ?>

        <main class="admin-content">
            <header class="admin-topbar">
                <h1>Вітаємо, <?php echo htmlspecialchars($_SESSION['username']); ?></h1>
                <p class="admin-topbar__meta">Огляд магазину та останні замовлення</p>
            </header>

            <section class="admin-stats" aria-label="Статистика">
                <article class="stat-card">
                    <span class="stat-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M21 16V8l-9-5-9 5v8l9 5 9-5z"/><path d="M12 4v16"/></svg>
                    </span>
                    <p class="stat-card__label">Всього товарів</p>
                    <p class="stat-card__value"><?php echo $totalProducts; ?></p>
                </article>
                <article class="stat-card">
                    <span class="stat-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                    </span>
                    <p class="stat-card__label">Всього замовлень</p>
                    <p class="stat-card__value"><?php echo $totalOrders; ?></p>
                </article>
                <article class="stat-card">
                    <span class="stat-card__icon" aria-hidden="true">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="2" y="6" width="20" height="12" rx="2"/><circle cx="12" cy="12" r="2"/><path d="M6 10h.01M18 10h.01"/></svg>
                    </span>
                    <p class="stat-card__label">Загальний дохід</p>
                    <p class="stat-card__value">
                        <?php echo adminFormatMoney($totalRevenue); ?>
                        <span class="stat-currency">грн</span>
                    </p>
                </article>
            </section>

            <div class="admin-panels">
                <section class="admin-panel admin-panel--wide">
                    <div class="admin-panel__head">
                        <h2>Останні замовлення</h2>
                        <a href="manage_orders.php" class="admin-panel__link">Усі замовлення →</a>
                    </div>
                    <div class="table-responsive">
                        <?php if (empty($recentOrders)): ?>
                        <p class="admin-empty">Замовлень ще немає</p>
                        <?php else: ?>
                        <table class="admin-table">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Клієнт</th>
                                    <th>Email</th>
                                    <th>Сума</th>
                                    <th>Статус</th>
                                    <th>Дата</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recentOrders as $order):
                                    $status = $order['status'];
                                    $statusClass = preg_replace('/[^a-z]/', '', strtolower($status));
                                ?>
                                <tr>
                                    <td class="cell-id">#<?php echo (int)$order['id']; ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                    <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                    <td class="cell-money">
                                        <?php echo adminFormatMoney((float)$order['total_price']); ?>
                                        <small>грн</small>
                                    </td>
                                    <td>
                                        <span class="status-badge status-badge--<?php echo htmlspecialchars($statusClass); ?>">
                                            <?php echo htmlspecialchars(adminOrderStatusLabel($status)); ?>
                                        </span>
                                    </td>
                                    <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                                </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                        <?php endif; ?>
                    </div>
                </section>

                <section class="admin-panel admin-panel--side">
                    <div class="admin-panel__head">
                        <h2>Швидкі дії</h2>
                    </div>
                    <div class="quick-actions">
                        <a href="add_product.php" class="quick-action quick-action--primary">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="9"/><path d="M12 8v8M8 12h8"/></svg>
                            Додати товар
                        </a>
                        <a href="manage_orders.php" class="quick-action">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/></svg>
                            Керувати замовленнями
                        </a>
                        <a href="manage_products.php" class="quick-action">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M21 16V8l-9-5-9 5v8l9 5 9-5z"/></svg>
                            Каталог товарів
                        </a>
                    </div>
                </section>
            </div>
        </main>
    </div>
    <?php include 'includes/scripts.php'; ?>
</body>
</html>
