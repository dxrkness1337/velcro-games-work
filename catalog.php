<?php
session_start();
require_once 'php/db.php';
require_once 'php/helpers.php';

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$searchQuery = isset($_GET['q']) ? trim($_GET['q']) : '';
$minPrice = isset($_GET['min_price']) && $_GET['min_price'] !== '' ? (float)$_GET['min_price'] : null;
$maxPrice = isset($_GET['max_price']) && $_GET['max_price'] !== '' ? (float)$_GET['max_price'] : null;
$filterAge = isset($_GET['age']) ? trim($_GET['age']) : '';
$filterMaterial = isset($_GET['material']) ? trim($_GET['material']) : '';

$sql = 'SELECT * FROM products WHERE stock > 0 AND is_deleted = 0';
$params = [];

if ($category !== '') {
    $sql .= " AND category = ?";
    $params[] = $category;
}
if ($searchQuery !== '') {
    $sql .= " AND (name LIKE ? OR description LIKE ?)";
    $params[] = '%' . $searchQuery . '%';
    $params[] = '%' . $searchQuery . '%';
}
if ($minPrice !== null) {
    $sql .= " AND price >= ?";
    $params[] = $minPrice;
}
if ($maxPrice !== null) {
    $sql .= " AND price <= ?";
    $params[] = $maxPrice;
}

$sql .= " ORDER BY created_at DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($filterAge !== '') {
    $products = array_values(array_filter($products, function ($p) use ($filterAge) {
        return productAgeGroup($p['category']) === $filterAge;
    }));
}
if ($filterMaterial !== '') {
    $products = array_values(array_filter($products, function ($p) use ($filterMaterial) {
        return productMaterial($p['category']) === $filterMaterial;
    }));
}

$stmt = $pdo->query('SELECT DISTINCT category FROM products WHERE stock > 0 AND is_deleted = 0');
$categories = $stmt->fetchAll(PDO::FETCH_COLUMN);

$ageGroups = [];
foreach ($categories as $cat) {
    $age = productAgeGroup($cat);
    if (!in_array($age, $ageGroups, true)) {
        $ageGroups[] = $age;
    }
}
sort($ageGroups);

$cartCount = array_sum($_SESSION['cart']);
$navActive = 'catalog';
$productCount = count($products);
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php include 'includes/theme_head_start.php'; ?>
    <title><?php echo $category ? htmlspecialchars($category) . ' — ' : ''; ?>Каталог — Майстерня ігор</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    <link rel="stylesheet" href="css/catalog.css">
    <?php include 'includes/theme_head_end.php'; ?>
</head>
<body class="page-catalog">
    <?php include 'includes/header.php'; ?>

    <main class="catalog-main">
        <div class="container">
            <header class="catalog-page-head">
                <nav class="breadcrumbs" aria-label="Навігація">
                    <a href="index.php">Головна</a>
                    <span class="breadcrumbs__sep" aria-hidden="true">/</span>
                    <?php if ($category): ?>
                        <a href="catalog.php">Каталог</a>
                        <span class="breadcrumbs__sep" aria-hidden="true">/</span>
                        <span class="breadcrumbs__current"><?php echo htmlspecialchars($category); ?></span>
                    <?php else: ?>
                        <span class="breadcrumbs__current">Каталог</span>
                    <?php endif; ?>
                </nav>
                <div class="catalog-page-head__row">
                    <div>
                        <h1><?php echo $category ? htmlspecialchars($category) : 'Каталог товарів'; ?></h1>
                        <p class="catalog-page-head__meta"><?php echo $productCount; ?> <?php echo $productCount === 1 ? 'товар' : ($productCount < 5 ? 'товари' : 'товарів'); ?></p>
                    </div>
                </div>
            </header>

            <div class="catalog-layout">
                <aside class="catalog-sidebar">
                    <div class="sidebar-block">
                        <h3 class="sidebar-block__title">Категорії</h3>
                        <ul class="category-list">
                            <li>
                                <a href="catalog.php" class="category-link <?php echo $category === '' ? 'is-active' : ''; ?>">
                                    <span class="category-icon"><?php echo categoryAllIconSvg(); ?></span>
                                    <span>Всі товари</span>
                                </a>
                            </li>
                            <?php foreach ($categories as $cat): ?>
                            <li>
                                <a href="catalog.php?category=<?php echo urlencode($cat); ?>" class="category-link <?php echo $category === $cat ? 'is-active' : ''; ?>">
                                    <span class="category-icon"><?php echo categoryIconSvg($cat); ?></span>
                                    <span><?php echo htmlspecialchars($cat); ?></span>
                                </a>
                            </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>

                    <div class="sidebar-block sidebar-filters">
                        <h3 class="sidebar-block__title">Фільтри</h3>
                        <form class="filters-form" method="get" action="catalog.php" id="filtersForm">
                            <?php if ($category): ?>
                            <input type="hidden" name="category" value="<?php echo htmlspecialchars($category); ?>">
                            <?php endif; ?>
                            <?php if ($searchQuery): ?>
                            <input type="hidden" name="q" value="<?php echo htmlspecialchars($searchQuery); ?>">
                            <?php endif; ?>

                            <div class="filter-group">
                                <label class="filter-label">Ціна, грн</label>
                                <div class="filter-row">
                                    <input type="number" name="min_price" placeholder="Від" min="0" step="10" value="<?php echo $minPrice !== null ? (int)$minPrice : ''; ?>" class="filter-input">
                                    <span class="filter-dash">—</span>
                                    <input type="number" name="max_price" placeholder="До" min="0" step="10" value="<?php echo $maxPrice !== null ? (int)$maxPrice : ''; ?>" class="filter-input">
                                </div>
                            </div>

                            <div class="filter-group">
                                <label class="filter-label" for="filter-age">Вік дитини</label>
                                <select name="age" id="filter-age" class="filter-select">
                                    <option value="">Будь-який</option>
                                    <?php foreach ($ageGroups as $age): ?>
                                    <option value="<?php echo htmlspecialchars($age); ?>" <?php echo $filterAge === $age ? 'selected' : ''; ?>><?php echo htmlspecialchars($age); ?> років</option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="filter-group">
                                <label class="filter-label" for="filter-material">Матеріал</label>
                                <select name="material" id="filter-material" class="filter-select">
                                    <option value="">Усі</option>
                                    <option value="textile" <?php echo $filterMaterial === 'textile' ? 'selected' : ''; ?>>Текстиль + липучка</option>
                                    <option value="felt" <?php echo $filterMaterial === 'felt' ? 'selected' : ''; ?>>Фетр</option>
                                </select>
                            </div>

                            <div class="filter-actions">
                                <button type="submit" class="btn-filter-apply">Застосувати</button>
                                <a href="catalog.php<?php echo $category ? '?category=' . urlencode($category) : ''; ?>" class="btn-filter-reset">Скинути</a>
                            </div>
                        </form>
                    </div>
                </aside>

                <div class="catalog-content">
                    <?php if (empty($products)): ?>
                    <div class="catalog-empty">
                        <p>За вашим запитом товарів не знайдено.</p>
                        <a href="catalog.php" class="btn btn-secondary">Показати всі товари</a>
                    </div>
                    <?php else: ?>
                    <div class="products-grid products-grid--catalog">
                        <?php foreach ($products as $product):
                            $variant = 'catalog';
                            include 'includes/product_card.php';
                        endforeach; ?>
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </main>
    <?php include 'includes/footer.php'; ?>

    <script src="js/theme.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
