<?php
session_start();
require_once 'php/db.php';
require_once 'php/helpers.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$stmt = $pdo->query('SELECT * FROM products WHERE stock > 0 AND is_deleted = 0 ORDER BY created_at DESC LIMIT 6');
$featuredProducts = $stmt->fetchAll(PDO::FETCH_ASSOC);

$stmt = $pdo->query('SELECT DISTINCT category FROM products WHERE stock > 0 AND is_deleted = 0');
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

$cartCount = array_sum($_SESSION['cart']);

$allIcon = categoryAllIconSvg();
$navActive = 'index';
$searchQuery = '';
$category = '';
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/theme_head_start.php'; ?>
    <title>Майстерня ігор на липучках</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/home.css">
    <?php include 'includes/theme_head_end.php'; ?>
</head>
<body class="page-home">
    <?php include 'includes/header.php'; ?>

    <?php if (isset($_GET['error']) && $_GET['error'] === 'access_denied'): ?>
    <div class="container" style="padding-top: 1rem;">
        <div class="checkout-alert checkout-alert--error" style="margin-bottom: 0;">Доступ заборонено. У вас немає прав адміністратора.</div>
    </div>
    <?php endif; ?>

    <main>
        <div class="container">
            <div class="main-layout">
                <aside class="main-sidebar">
                    <div class="sidebar-section">
                        <h3 class="sidebar-title">Категорії</h3>
                        <ul class="category-list">
                            <li>
                                <a href="catalog.php" class="category-link is-active">
                                    <span class="category-icon"><?php echo $allIcon; ?></span>
                                    <span>Всі товари</span>
                                </a>
                            </li>
                            <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="catalog.php?category=<?php echo urlencode($cat); ?>" class="category-link">
                                    <span class="category-icon"><?php echo categoryIconSvg($cat); ?></span>
                                    <span><?php echo htmlspecialchars($cat); ?></span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </aside>

                <div class="main-content">
                    <section class="hero-banner">
                        <div class="hero-banner__visual" aria-hidden="true"></div>
                        <div class="banner-content">
                            <p class="hero-eyebrow">Ручна робота · Безпечні матеріали</p>
                            <h2><span class="hero-title-accent">Інтерактивні</span> ігри на липучках</h2>
                            <p>Якісні набори для розвитку уваги, моторики та творчості ваших дітей</p>
                            <a href="catalog.php" class="btn btn-hero">Переглянути каталог</a>
                        </div>
                    </section>

                    <section class="products-section">
                        <div class="section-header">
                            <h2>Популярні товари</h2>
                            <a href="catalog.php" class="section-link">Увесь каталог →</a>
                        </div>
                        <div class="products-grid products-grid--home">
                            <?php foreach ($featuredProducts as $product):
                                $variant = 'home';
                                include 'includes/product_card.php';
                            endforeach; ?>
                        </div>
                        <div class="text-center section-cta">
                            <a href="catalog.php" class="btn btn-secondary">Переглянути весь каталог</a>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>

    <script src="js/theme.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
