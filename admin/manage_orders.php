<?php
session_start();
require_once '../php/db.php';
require_once 'require_admin.php';
require_once 'includes/helpers.php';

// Handle status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $orderId = $_POST['order_id'];
    $status = $_POST['status'];
    $stmt = $pdo->prepare("UPDATE orders SET status = ? WHERE id = ?");
    $stmt->execute([$status, $orderId]);
    header('Location: manage_orders.php');
    exit;
}

// Fetch all orders
$stmt = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC");
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

$adminNavActive = 'manage_orders';
$adminPageTitle = 'Замовлення';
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
            <div class="admin-header">
                <h1>Керування замовленнями</h1>
            </div>

            <section class="admin-section">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Клієнт</th>
                                <th>Email</th>
                                <th>Телефон</th>
                                <th>Адреса</th>
                                <th>Сума</th>
                                <th>Статус</th>
                                <th>Дата</th>
                                <th>Дії</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($orders as $order): ?>
                            <tr>
                                <td class="cell-id">#<?php echo (int)$order['id']; ?></td>
                                <td><?php echo htmlspecialchars($order['customer_name']); ?></td>
                                <td><?php echo htmlspecialchars($order['customer_email']); ?></td>
                                <td><?php echo htmlspecialchars($order['customer_phone']); ?></td>
                                <td><?php echo htmlspecialchars($order['address']); ?></td>
                                <td class="cell-money"><?php echo adminFormatMoney((float)$order['total_price']); ?> <small>грн</small></td>
                                <td>
                                    <?php $statusClass = preg_replace('/[^a-z]/', '', strtolower($order['status'])); ?>
                                    <span class="status-badge status-badge--<?php echo htmlspecialchars($statusClass); ?>">
                                        <?php echo htmlspecialchars(adminOrderStatusLabel($order['status'])); ?>
                                    </span>
                                </td>
                                <td><?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></td>
                                <td>
                                    <form method="POST" style="display: inline;">
                                        <input type="hidden" name="order_id" value="<?php echo $order['id']; ?>">
                                        <input type="hidden" name="update_status" value="1">
                                        <select name="status" onchange="this.form.submit()">
                                            <option value="pending" <?php echo $order['status'] === 'pending' ? 'selected' : ''; ?>>Очікує</option>
                                            <option value="processing" <?php echo $order['status'] === 'processing' ? 'selected' : ''; ?>>В обробці</option>
                                            <option value="completed" <?php echo $order['status'] === 'completed' ? 'selected' : ''; ?>>Виконано</option>
                                            <option value="cancelled" <?php echo $order['status'] === 'cancelled' ? 'selected' : ''; ?>>Скасовано</option>
                                        </select>
                                    </form>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <?php include 'includes/scripts.php'; ?>
</body>
</html>
