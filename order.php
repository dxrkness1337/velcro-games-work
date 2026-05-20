<?php
session_start();
require_once 'php/db.php';
require_once 'php/helpers.php';
require_once 'php/site_config.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$cartItems = [];
$subtotal = 0;

if (!empty($_SESSION['cart'])) {
    $placeholders = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_deleted = 0");
    $stmt->execute(array_keys($_SESSION['cart']));
    $productsInCart = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($productsInCart as $product) {
        $qty = (int)$_SESSION['cart'][$product['id']];
        $lineTotal = $product['price'] * $qty;
        $subtotal += $lineTotal;
        $cartItems[] = [
            'product' => $product,
            'quantity' => $qty,
            'line_total' => $lineTotal,
        ];
    }
}

$cartCount = array_sum($_SESSION['cart']);
$navActive = 'order';
$searchQuery = '';
$category = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $customerName = trim($_POST['customer_name'] ?? '');
    $customerEmail = trim($_POST['customer_email'] ?? '');
    $customerPhone = trim($_POST['customer_phone'] ?? '');
    $addressNote = trim($_POST['address'] ?? '');
    $deliveryType = $_POST['delivery_type'] ?? 'delivery';
    $paymentMethod = $_POST['payment_method'] ?? 'cash';
    $deliveryTime = $_POST['delivery_time'] ?? 'asap';
    $deliveryBranch = trim($_POST['delivery_branch'] ?? '');
    $productIds = $_POST['product_id'] ?? [];
    $quantities = $_POST['quantity'] ?? [];

    $totalPrice = 0;
    $orderItems = [];

    foreach ($productIds as $index => $productId) {
        $qty = isset($quantities[$index]) ? (int)$quantities[$index] : 0;
        if ($qty > 0) {
            $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND is_deleted = 0');
            $stmt->execute([$productId]);
            $product = $stmt->fetch(PDO::FETCH_ASSOC);

            if ($product) {
                $itemTotal = $product['price'] * $qty;
                $totalPrice += $itemTotal;
                $orderItems[] = [
                    'product_id' => $productId,
                    'quantity' => $qty,
                    'price' => $product['price'],
                ];
            }
        }
    }

    if ($totalPrice > 0 && $customerName && $customerEmail && $customerPhone) {
        $deliveryLabels = [
            'delivery' => 'Доставка',
            'pickup' => 'Самовивіз',
        ];
        $paymentLabels = [
            'card' => 'Картка онлайн',
            'cash' => 'Готівка',
            'on_delivery' => 'При отриманні',
        ];
        $timeLabels = [
            'asap' => 'Якомога швидше',
            'scheduled' => 'Обрати час',
        ];

        $addressParts = [
            'Спосіб: ' . ($deliveryLabels[$deliveryType] ?? $deliveryType),
            'Оплата: ' . ($paymentLabels[$paymentMethod] ?? $paymentMethod),
            'Час: ' . ($timeLabels[$deliveryTime] ?? $deliveryTime),
        ];
        if ($deliveryBranch) {
            $addressParts[] = 'Відділення: ' . $deliveryBranch;
        }
        if ($addressNote) {
            $addressParts[] = $addressNote;
        }
        $fullAddress = implode("\n", $addressParts);

        $userId = $_SESSION['user_id'] ?? null;
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, customer_name, customer_email, customer_phone, address, total_price, status) VALUES (?, ?, ?, ?, ?, ?, 'pending')");
        $stmt->execute([$userId, $customerName, $customerEmail, $customerPhone, $fullAddress, $totalPrice]);
        $orderId = $pdo->lastInsertId();

        $stmt = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
        foreach ($orderItems as $item) {
            $stmt->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
        }

        $_SESSION['cart'] = [];
        $successMessage = "Замовлення #{$orderId} успішно оформлено!";
        $successTotal = $totalPrice;
        $cartItems = [];
        $subtotal = 0;
    } else {
        $errorMessage = empty($orderItems)
            ? 'Додайте товари до замовлення'
            : 'Заповніть усі обовʼязкові поля';
    }
}
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/theme_head_start.php'; ?>
    <title>Оформлення замовлення — Майстерня ігор</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/order.css">
    <?php include 'includes/theme_head_end.php'; ?>
</head>
<body class="page-order">
    <?php include 'includes/header.php'; ?>

    <main class="checkout-main">
        <div class="container">
            <header class="checkout-head">
                <nav class="breadcrumbs" aria-label="Навігація">
                    <a href="index.php">Головна</a>
                    <span class="breadcrumbs__sep">/</span>
                    <span class="breadcrumbs__current">Оформлення замовлення</span>
                </nav>
                <h1>Оформлення замовлення</h1>
            </header>

            <?php if (!empty($successMessage)): ?>
            <div class="checkout-alert checkout-alert--success">
                <strong><?php echo htmlspecialchars($successMessage); ?></strong>
                <p>Сума: <?php echo number_format($successTotal, 0, '.', ' '); ?> грн. Ми звʼяжемося з вами найближчим часом.</p>
                <a href="catalog.php" class="btn btn-secondary">Повернутись до каталогу</a>
            </div>
            <?php elseif (empty($cartItems)): ?>
            <div class="checkout-empty">
                <p>Кошик порожній. Додайте товари перед оформленням.</p>
                <a href="catalog.php" class="btn btn-primary">Перейти до каталогу</a>
            </div>
            <?php else: ?>

            <?php if (!empty($errorMessage)): ?>
            <div class="checkout-alert checkout-alert--error"><?php echo htmlspecialchars($errorMessage); ?></div>
            <?php endif; ?>

            <form method="POST" class="checkout-layout" id="orderForm" novalidate>
                <div class="checkout-main-col">
                    <?php if (!isset($_SESSION['user_id'])): ?>
                    <div class="auth-hint">
                        <span class="auth-hint__icon" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/></svg>
                        </span>
                        <p>Авторизуйтесь, щоб спростити процес замовлення та відстежувати статус</p>
                        <a href="login.php" class="auth-hint__link">Увійти</a>
                    </div>
                    <?php endif; ?>

                    <section class="checkout-card">
                        <h2 class="checkout-card__title">Контактні дані</h2>
                        <div class="form-grid">
                            <div class="form-field form-field--full">
                                <label for="customer_name">Імʼя та прізвище</label>
                                <input type="text" id="customer_name" name="customer_name" required placeholder="Олена Коваленко">
                            </div>
                            <div class="form-field">
                                <label for="customer_phone">Телефон</label>
                                <input type="tel" id="customer_phone" name="customer_phone" required placeholder="+380 XX XXX XX XX">
                            </div>
                            <div class="form-field">
                                <label for="customer_email">Email</label>
                                <input type="email" id="customer_email" name="customer_email" required placeholder="email@example.com">
                            </div>
                        </div>
                    </section>

                    <section class="checkout-card">
                        <h2 class="checkout-card__title">Спосіб отримання</h2>
                        <div class="delivery-tabs" role="tablist">
                            <button type="button" class="delivery-tab is-active" data-delivery="delivery" role="tab" aria-selected="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M1 6h15v9H1z"/><path d="M16 9h4l3 4v2h-7V9z"/><circle cx="5.5" cy="18" r="2"/><circle cx="18.5" cy="18" r="2"/></svg>
                                Доставка
                            </button>
                            <button type="button" class="delivery-tab" data-delivery="pickup" role="tab" aria-selected="false">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 9l9-6 9 6v11H3z"/><path d="M9 22V12h6v10"/></svg>
                                Самовивіз
                            </button>
                        </div>
                        <input type="hidden" name="delivery_type" id="delivery_type" value="delivery">

                        <div class="delivery-panel" id="deliveryPanel">
                            <label for="delivery_branch" class="filter-label">Відділення / адреса</label>
                            <input type="text" id="delivery_branch" name="delivery_branch" class="checkout-input" placeholder="Нова Пошта №1, вул. ...">
                            <div class="map-placeholder" aria-hidden="true">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7z"/><circle cx="12" cy="9" r="2.5"/></svg>
                                <span>Оберіть відділення на карті або введіть адресу вручну</span>
                            </div>
                            <div class="form-field form-field--full" style="margin-top:0.75rem">
                                <label for="address">Коментар до доставки</label>
                                <textarea id="address" name="address" rows="2" class="checkout-input" placeholder="Підʼїзд, поверх, час звʼязку..."></textarea>
                            </div>
                        </div>

                        <div class="delivery-panel is-hidden" id="pickupPanel">
                            <p class="pickup-note">Самовивіз з майстерні: <strong>м. <?php echo htmlspecialchars(SITE_CITY); ?></strong>, <?php echo htmlspecialchars(SITE_COUNTRY); ?>, пн–пт 10:00–18:00</p>
                        </div>
                    </section>

                    <section class="checkout-card">
                        <h2 class="checkout-card__title">Коли?</h2>
                        <div class="time-chips">
                            <label class="time-chip is-active">
                                <input type="radio" name="delivery_time" value="asap" checked>
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
                                Якомога швидше
                            </label>
                            <label class="time-chip">
                                <input type="radio" name="delivery_time" value="scheduled">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><rect x="3" y="4" width="18" height="18" rx="2"/><path d="M16 2v4M8 2v4M3 10h18"/></svg>
                                Обрати час
                            </label>
                        </div>
                    </section>

                    <section class="checkout-card">
                        <h2 class="checkout-card__title">Спосіб оплати</h2>
                        <div class="payment-options">
                            <label class="payment-option is-active">
                                <input type="radio" name="payment_method" value="on_delivery" checked>
                                <span class="payment-option__label">При отриманні</span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="card">
                                <span class="payment-option__label">Картка онлайн</span>
                            </label>
                            <label class="payment-option">
                                <input type="radio" name="payment_method" value="cash">
                                <span class="payment-option__label">Готівка</span>
                            </label>
                        </div>
                    </section>
                </div>

                <aside class="checkout-sidebar">
                    <div class="checkout-sidebar__inner">
                        <h2 class="checkout-sidebar__title">Ваше замовлення</h2>

                        <ul class="checkout-items">
                            <?php foreach ($cartItems as $item):
                                $p = $item['product'];
                                $qty = $item['quantity'];
                                $maxStock = (int)$p['stock'];
                            ?>
                            <li class="checkout-item" data-price="<?php echo $p['price']; ?>" data-id="<?php echo $p['id']; ?>">
                                <img src="images/<?php echo htmlspecialchars($p['image']); ?>" alt="" class="checkout-item__thumb" width="72" height="72">
                                <div class="checkout-item__info">
                                    <div class="checkout-item__row">
                                        <span class="checkout-item__name"><?php echo htmlspecialchars($p['name']); ?></span>
                                        <span class="checkout-item__line-price"><?php echo number_format($item['line_total'], 0, '.', ' '); ?> ₴</span>
                                    </div>
                                    <div class="qty-control">
                                        <button type="button" class="qty-btn qty-btn--minus" aria-label="Зменшити">−</button>
                                        <span class="qty-value"><?php echo $qty; ?></span>
                                        <button type="button" class="qty-btn qty-btn--plus" aria-label="Збільшити" data-max="<?php echo $maxStock; ?>">+</button>
                                        <input type="hidden" name="quantity[]" value="<?php echo $qty; ?>" data-price="<?php echo $p['price']; ?>">
                                        <input type="hidden" name="product_id[]" value="<?php echo $p['id']; ?>">
                                    </div>
                                    <button type="button" class="checkout-item__remove is-hidden">Видалити</button>
                                </div>
                            </li>
                            <?php endforeach; ?>
                        </ul>

                        <div class="promo-block">
                            <label for="promo_code" class="sr-only">Промокод</label>
                            <input type="text" id="promo_code" name="promo_code" class="checkout-input" placeholder="Промокод">
                            <button type="button" class="btn-promo" id="applyPromo">Застосувати</button>
                        </div>

                        <dl class="checkout-totals">
                            <div class="checkout-totals__row">
                                <dt>Товари</dt>
                                <dd id="subtotalDisplay"><?php echo number_format($subtotal, 0, '.', ' '); ?> ₴</dd>
                            </div>
                            <div class="checkout-totals__row">
                                <dt>Доставка</dt>
                                <dd id="deliveryDisplay">За тарифами</dd>
                            </div>
                            <div class="checkout-totals__row checkout-totals__row--total">
                                <dt>До сплати</dt>
                                <dd id="totalPrice"><?php echo number_format($subtotal, 0, '.', ' '); ?> <span>₴</span></dd>
                            </div>
                        </dl>

                        <button type="submit" class="btn-checkout">Оформити замовлення</button>
                        <p class="checkout-legal">Натискаючи кнопку, ви погоджуєтесь з обробкою персональних даних</p>
                    </div>
                </aside>
            </form>
            <?php endif; ?>
        </div>
    </main>
    <?php $footerCompact = true; include 'includes/footer.php'; ?>

    <script src="js/theme.js"></script>
    <script src="js/main.js"></script>
    <script src="js/order.js"></script>
</body>
</html>
