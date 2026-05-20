<?php
session_start();
require_once 'php/db.php';
require_once 'php/helpers.php';

if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

$userId = $_SESSION['user_id'];

$stmt = $pdo->prepare(
    'SELECT f.product_id, p.name, p.description, p.price, p.image, p.category, p.stock
     FROM favorites f
     JOIN products p ON f.product_id = p.id
     WHERE f.user_id = ? AND p.is_deleted = 0
     ORDER BY f.created_at DESC'
);
$stmt->execute([$userId]);
$favorites = $stmt->fetchAll(PDO::FETCH_ASSOC);

$navActive = '';
$searchQuery = '';
$category = '';
$favCount = count($favorites);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/theme_head_start.php'; ?>
    <title>Обране — Майстерня ігор</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/favorites.css">
    <?php include 'includes/theme_head_end.php'; ?>
</head>
<body class="page-favorites">
    <?php include 'includes/header.php'; ?>

    <main class="favorites-page">
        <div class="container">
            <header class="favorites-page-head">
                <nav class="breadcrumbs" aria-label="Навігація">
                    <a href="index.php">Головна</a>
                    <span class="breadcrumbs__sep">/</span>
                    <span class="breadcrumbs__current">Обране</span>
                </nav>
                <h1>Обране</h1>
                <?php if ($favCount > 0): ?>
                <p class="favorites-page-head__meta"><?php echo $favCount; ?> <?php echo $favCount === 1 ? 'товар' : ($favCount < 5 ? 'товари' : 'товарів'); ?></p>
                <?php else: ?>
                <p class="favorites-page-head__meta">Ваші улюблені товари</p>
                <?php endif; ?>
            </header>

            <?php if (empty($favorites)): ?>
            <div class="favorites-empty" id="favoritesEmpty">
                <div class="favorites-empty__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 20.5l-1.45-1.32C5.4 14.36 2 11.28 2 7.5A4.5 4.5 0 0 1 6.5 3c2.09 0 3.09 1.24 3.5 2.09C10.41 4.24 11.41 3 13.5 3A4.5 4.5 0 0 1 18 7.5c0 3.78-3.4 6.86-8.55 11.68L12 20.5z"/></svg>
                </div>
                <h2>Поки що порожньо</h2>
                <p>Збережіть ігри сердечком у каталозі — вони з’являться тут</p>
                <a href="catalog.php" class="btn btn-primary">Перейти до каталогу</a>
            </div>
            <?php else: ?>
            <div class="wishlist-grid" id="wishlistGrid">
                <?php foreach ($favorites as $favorite):
                    $pid = (int)$favorite['product_id'];
                    $stock = (int)$favorite['stock'];
                    $stockClass = stockStatusClass($stock);
                    $stockLabel = stockStatusLabel($stock);
                ?>
                <article class="wishlist-card" data-product-id="<?php echo $pid; ?>">
                    <div class="wishlist-card__media">
                        <a href="catalog.php" class="wishlist-card__image-link">
                            <img src="images/<?php echo htmlspecialchars($favorite['image']); ?>" alt="<?php echo htmlspecialchars($favorite['name']); ?>" loading="lazy">
                        </a>
                        <button type="button"
                                class="wishlist-card__heart favorite-btn active"
                                aria-label="Видалити з обраного"
                                data-product-id="<?php echo $pid; ?>">
                            <svg class="heart-icon" viewBox="0 0 24 24" fill="currentColor" stroke="currentColor" stroke-width="1.75"><path d="M12 20.5l-1.45-1.32C5.4 14.36 2 11.28 2 7.5A4.5 4.5 0 0 1 6.5 3c2.09 0 3.09 1.24 3.5 2.09C10.41 4.24 11.41 3 13.5 3A4.5 4.5 0 0 1 18 7.5c0 3.78-3.4 6.86-8.55 11.68L12 20.5z"/></svg>
                        </button>
                    </div>
                    <div class="wishlist-card__body">
                        <span class="wishlist-card__category"><?php echo htmlspecialchars($favorite['category']); ?></span>
                        <h2 class="wishlist-card__title">
                            <a href="catalog.php"><?php echo htmlspecialchars($favorite['name']); ?></a>
                        </h2>
                        <p class="wishlist-card__desc"><?php echo htmlspecialchars($favorite['description']); ?></p>
                        <span class="wishlist-card__stock product-stock <?php echo $stockClass; ?>"><?php echo htmlspecialchars($stockLabel); ?></span>
                        <div class="wishlist-card__footer">
                            <span class="wishlist-card__price"><?php echo number_format($favorite['price'], 0, '.', ' '); ?> <small>₴</small></span>
                            <?php if ($stock > 0): ?>
                            <button type="button" class="btn-wishlist-cart" onclick="addToCart(<?php echo $pid; ?>)" aria-label="Додати в кошик">
                                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" aria-hidden="true"><path d="M6 6h15l-1.5 9H8L6 6z"/><circle cx="9" cy="20" r="1"/><circle cx="18" cy="20" r="1"/></svg>
                                <span>У кошик</span>
                            </button>
                            <?php else: ?>
                            <span class="wishlist-card__unavailable">Немає в наявності</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="favorites-empty favorites-empty--hidden" id="favoritesEmptyDynamic" hidden>
                <div class="favorites-empty__icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><path d="M12 20.5l-1.45-1.32C5.4 14.36 2 11.28 2 7.5A4.5 4.5 0 0 1 6.5 3c2.09 0 3.09 1.24 3.5 2.09C10.41 4.24 11.41 3 13.5 3A4.5 4.5 0 0 1 18 7.5c0 3.78-3.4 6.86-8.55 11.68L12 20.5z"/></svg>
                </div>
                <h2>Поки що порожньо</h2>
                <p>Збережіть ігри сердечком у каталозі — вони з’являться тут</p>
                <a href="catalog.php" class="btn btn-primary">Перейти до каталогу</a>
            </div>
            <?php endif; ?>
        </div>
    </main>
    <?php $footerCompact = true; include 'includes/footer.php'; ?>

    <script src="js/theme.js"></script>
    <script src="js/main.js"></script>
    <script src="js/favorites.js"></script>
</body>
</html>
