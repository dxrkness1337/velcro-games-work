<?php
session_start();
require_once 'php/db.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'clear') {
    $_SESSION['cart'] = [];
    header('Location: cart.php');
    exit;
}

$cartItems = [];
$totalPrice = 0;
$itemCount = 0;

if (!empty($_SESSION['cart'])) {
    $placeholders = str_repeat('?,', count($_SESSION['cart']) - 1) . '?';
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_deleted = 0");
    $stmt->execute(array_keys($_SESSION['cart']));
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as $product) {
        $quantity = (int)$_SESSION['cart'][$product['id']];
        if ($quantity <= 0) {
            continue;
        }
        $itemTotal = $product['price'] * $quantity;
        $totalPrice += $itemTotal;
        $itemCount += $quantity;
        $cartItems[] = [
            'product' => $product,
            'quantity' => $quantity,
            'item_total' => $itemTotal,
        ];
    }
}

$cartCount = array_sum($_SESSION['cart']);
$navActive = 'cart';
$searchQuery = '';
$category = '';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/theme_head_start.php'; ?>
    <title>Кошик — Майстерня ігор</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/cart.css">
    <?php include 'includes/theme_head_end.php'; ?>
</head>
<body class="page-cart">
    <?php include 'includes/header.php'; ?>

    <main class="cart-page">
        <div class="container">
            <header class="cart-page-head">
                <nav class="breadcrumbs" aria-label="Навігація">
                    <a href="index.php">Головна</a>
                    <span class="breadcrumbs__sep">/</span>
                    <span class="breadcrumbs__current">Кошик</span>
                </nav>
                <h1>Кошик</h1>
                <?php if (!empty($cartItems)): ?>
                <p class="cart-page-head__meta" id="cartMeta"><?php echo $itemCount; ?> <?php echo $itemCount === 1 ? 'товар' : ($itemCount < 5 ? 'товари' : 'товарів'); ?></p>
                <?php endif; ?>
            </header>

            <?php if (empty($cartItems)): ?>
            <div class="cart-empty" id="cartEmpty">
                <div class="cart-empty__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M6 6h15l-1.5 9H8L6 6z"/><circle cx="9" cy="20" r="1.5"/><circle cx="18" cy="20" r="1.5"/><path d="M6 6L5 3H2"/></svg>
                </div>
                <h2>Кошик порожній</h2>
                <p>Додайте ігри з каталогу — вони з’являться тут</p>
                <a href="catalog.php" class="btn btn-primary">Перейти до каталогу</a>
            </div>
            <?php else: ?>
            <div class="cart-layout" id="cartLayout">
                <section class="cart-list-col" aria-label="Список товарів">
                    <ul class="cart-list" id="cartList">
                        <?php foreach ($cartItems as $item):
                            $p = $item['product'];
                        ?>
                        <li class="cart-line"
                            data-product-id="<?php echo (int)$p['id']; ?>"
                            data-price="<?php echo $p['price']; ?>"
                            data-max="<?php echo (int)$p['stock']; ?>">
                            <a href="catalog.php" class="cart-line__thumb">
                                <img src="images/<?php echo htmlspecialchars($p['image']); ?>" alt="<?php echo htmlspecialchars($p['name']); ?>" width="80" height="80">
                            </a>
                            <div class="cart-line__body">
                                <div class="cart-line__info">
                                    <a href="catalog.php" class="cart-line__name"><?php echo htmlspecialchars($p['name']); ?></a>
                                    <span class="cart-line__unit"><?php echo number_format($p['price'], 0, '.', ' '); ?> ₴ / шт.</span>
                                </div>
                                <div class="cart-line__actions">
                                    <div class="qty-control qty-control--cart">
                                        <button type="button" class="qty-btn qty-btn--minus" aria-label="Зменшити">−</button>
                                        <span class="qty-value"><?php echo $item['quantity']; ?></span>
                                        <button type="button" class="qty-btn qty-btn--plus" aria-label="Збільшити">+</button>
                                    </div>
                                    <span class="cart-line__total"><?php echo number_format($item['item_total'], 0, '.', ' '); ?> ₴</span>
                                    <button type="button" class="cart-line__remove" aria-label="Видалити товар">
                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75"><path d="M3 6h18M8 6V4h8v2M19 6l-1 14H6L5 6"/><path d="M10 11v6M14 11v6"/></svg>
                                    </button>
                                </div>
                            </div>
                        </li>
                        <?php endforeach; ?>
                    </ul>
                    <a href="catalog.php" class="cart-add-more">← Додати ще товари</a>
                </section>

                <aside class="cart-summary-col">
                    <div class="cart-summary-card">
                        <h2 class="cart-summary-card__title">Разом</h2>

                        <div class="promo-block">
                            <input type="text" id="promoCode" class="checkout-input" placeholder="Промокод" autocomplete="off">
                            <button type="button" class="btn-promo" id="applyPromo">OK</button>
                        </div>

                        <dl class="cart-totals">
                            <div class="cart-totals__row">
                                <dt>Товари</dt>
                                <dd id="subtotalDisplay"><?php echo number_format($totalPrice, 0, '.', ' '); ?> ₴</dd>
                            </div>
                            <div class="cart-totals__row" id="discountRow" hidden>
                                <dt>Знижка</dt>
                                <dd id="discountDisplay">−0 ₴</dd>
                            </div>
                            <div class="cart-totals__row cart-totals__row--total">
                                <dt>До сплати</dt>
                                <dd id="totalDisplay"><?php echo number_format($totalPrice, 0, '.', ' '); ?> <span>₴</span></dd>
                            </div>
                        </dl>

                        <a href="order.php" class="btn-cart-checkout" id="checkoutBtn">Оформити замовлення</a>
                        <button type="button" class="cart-clear-link" id="clearCartBtn">Очистити кошик</button>
                    </div>
                </aside>
            </div>
            <?php endif; ?>
        </div>
    </main>
    <?php $footerCompact = true; include 'includes/footer.php'; ?>

    <script src="js/theme.js"></script>
    <script src="js/main.js"></script>
    <script src="js/cart.js"></script>
</body>
</html>
