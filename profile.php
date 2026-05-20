<?php
session_start();
require_once 'php/db.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];
$username = $_SESSION['username'];

$stmt = $pdo->prepare('SELECT id, username, email, created_at FROM users WHERE id = ?');
$stmt->execute([$userId]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

// Fetch user's orders
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch order items for each order
foreach ($orders as &$order) {
    $stmt = $pdo->prepare("SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?");
    $stmt->execute([$order['id']]);
    $order['items'] = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$cartCount = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;
$navActive = '';
$searchQuery = '';
$category = '';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/theme_head_start.php'; ?>
    <title>Особистий кабінет - Майстерня ігор на липучках</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <?php include 'includes/theme_head_end.php'; ?>
</head>
<body>
    <?php include 'includes/header.php'; ?>

    <main>
        <section class="page-header">
            <div class="container">
                <h1>Особистий кабінет</h1>
                <p>Ласкаво просимо, <?php echo htmlspecialchars($username); ?>!</p>
            </div>
        </section>

        <section class="profile-section">
            <div class="container">
                <div class="profile-content">
                    <div class="profile-sidebar">
                        <div class="user-info">
                            <h3>Інформація про користувача</h3>
                            <p><strong>Ім'я:</strong> <?php echo htmlspecialchars($username); ?></p>
                            <p><strong>ID:</strong> <?php echo $userId; ?></p>
                            <?php if (!empty($user['email'])): ?>
                            <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>
                            <?php endif; ?>
                            <p><strong>Дата реєстрації:</strong> <?php echo $user['created_at'] ? date('d.m.Y', strtotime($user['created_at'])) : '12.03.2026'; ?></p>
                        </div>
                        <div class="profile-actions">
                            <a href="logout.php" class="btn btn-danger btn-large">Вийти з акаунту</a>
                        </div>
                    </div>

                    <div class="profile-main">
                        <h2 id="orders">Історія замовлень</h2>
                        <?php if (empty($orders)): ?>
                            <div class="no-orders">
                                <p>У вас ще немає замовлень.</p>
                                <a href="catalog.php" class="btn btn-primary">Перейти до каталогу</a>
                            </div>
                        <?php else: ?>
                            <?php foreach ($orders as $order): ?>
                                <div class="order-card">
                                    <div class="order-header">
                                        <h3>Замовлення #<?php echo $order['id']; ?></h3>
                                        <span class="order-status order-status-<?php echo $order['status']; ?>">
                                            <?php 
                                            $statuses = [
                                                'pending' => 'Очікує',
                                                'processing' => 'В обробці',
                                                'completed' => 'Виконано',
                                                'cancelled' => 'Скасовано'
                                            ];
                                            echo $statuses[$order['status']] ?? $order['status'];
                                            ?>
                                        </span>
                                    </div>
                                    <div class="order-details">
                                        <p><strong>Дата:</strong> <?php echo date('d.m.Y H:i', strtotime($order['created_at'])); ?></p>
                                        <p><strong>Загальна сума:</strong> <?php echo number_format($order['total_price'], 2); ?> грн</p>
                                        <?php if ($order['customer_name']): ?>
                                            <p><strong>Ім'я:</strong> <?php echo htmlspecialchars($order['customer_name']); ?></p>
                                        <?php endif; ?>
                                        <?php if ($order['customer_email']): ?>
                                            <p><strong>Email:</strong> <?php echo htmlspecialchars($order['customer_email']); ?></p>
                                        <?php endif; ?>
                                        <?php if ($order['customer_phone']): ?>
                                            <p><strong>Телефон:</strong> <?php echo htmlspecialchars($order['customer_phone']); ?></p>
                                        <?php endif; ?>
                                        <?php if ($order['address']): ?>
                                            <p><strong>Адреса:</strong> <?php echo htmlspecialchars($order['address']); ?></p>
                                        <?php endif; ?>
                                    </div>
                                    <div class="order-items">
                                        <h4>Товари:</h4>
                                        <?php foreach ($order['items'] as $item): ?>
                                            <div class="order-item">
                                                <img src="images/<?php echo htmlspecialchars($item['image']); ?>" alt="<?php echo htmlspecialchars($item['name']); ?>">
                                                <div class="order-item-info">
                                                    <h5><?php echo htmlspecialchars($item['name']); ?></h5>
                                                    <p>Кількість: <?php echo $item['quantity']; ?></p>
                                                    <p>Ціна: <?php echo number_format($item['price'], 2); ?> грн</p>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </section>
    </main>
    <?php include 'includes/footer.php'; ?>
    <script src="js/theme.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
