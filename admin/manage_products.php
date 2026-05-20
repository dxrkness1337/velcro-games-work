<?php
session_start();
require_once '../php/db.php';
require_once '../php/helpers.php';
require_once 'require_admin.php';

if (isset($_GET['delete'])) {
    $productId = (int)$_GET['delete'];
    if ($productId > 0) {
        $stmt = $pdo->prepare('UPDATE products SET is_deleted = 1 WHERE id = ? AND is_deleted = 0');
        $stmt->execute([$productId]);
    }
    header('Location: manage_products.php?removed=1');
    exit;
}

$active = sqlProductActive();
$stmt = $pdo->query("SELECT * FROM products WHERE {$active} ORDER BY created_at DESC");
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

$adminNavActive = 'manage_products';
$adminPageTitle = 'Товари';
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
                <h1>Керування товарами</h1>
                <a href="add_product.php" class="btn btn-primary">➕ Додати товар</a>
            </div>

            <?php if (!empty($_GET['removed'])): ?>
            <div class="alert alert-success">Товар приховано з каталогу (м'яке видалення). Історія замовлень збережена.</div>
            <?php endif; ?>

            <section class="admin-section admin-section--table">
                <div class="table-responsive">
                    <table class="admin-table">
                        <thead>
                            <tr>
                                <th class="text-gray-900 dark:text-gray-100">ID</th>
                                <th class="text-gray-900 dark:text-gray-100">Зображення</th>
                                <th class="text-gray-900 dark:text-gray-100">Назва</th>
                                <th class="text-gray-900 dark:text-gray-100">Категорія</th>
                                <th class="text-gray-900 dark:text-gray-100">Ціна</th>
                                <th class="text-gray-900 dark:text-gray-100">На складі</th>
                                <th class="text-gray-900 dark:text-gray-100">Дії</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($products)): ?>
                            <tr>
                                <td colspan="7" class="admin-empty text-gray-900 dark:text-gray-100">Немає активних товарів</td>
                            </tr>
                            <?php else: ?>
                            <?php foreach ($products as $product): ?>
                            <tr>
                                <td class="cell-id text-gray-900 dark:text-gray-100"><?php echo (int)$product['id']; ?></td>
                                <td class="text-gray-900 dark:text-gray-100">
                                    <img src="../images/<?php echo htmlspecialchars($product['image']); ?>"
                                         alt="<?php echo htmlspecialchars($product['name']); ?>"
                                         class="table-image">
                                </td>
                                <td class="text-gray-900 dark:text-gray-100"><?php echo htmlspecialchars($product['name']); ?></td>
                                <td class="text-gray-900 dark:text-gray-100"><?php echo htmlspecialchars($product['category']); ?></td>
                                <td class="cell-money text-gray-900 dark:text-gray-100"><?php echo number_format($product['price'], 2); ?> <small>грн</small></td>
                                <td class="text-gray-900 dark:text-gray-100"><?php echo (int)$product['stock']; ?></td>
                                <td class="text-gray-900 dark:text-gray-100">
                                    <div class="admin-table-actions">
                                        <a href="edit_product.php?id=<?php echo (int)$product['id']; ?>"
                                           class="btn btn-edit">Редагувати</a>
                                        <a href="manage_products.php?delete=<?php echo (int)$product['id']; ?>"
                                           class="btn btn-delete"
                                           onclick="return confirm('Приховати товар з каталогу? Замовлення з цим товаром залишаться в історії.');">Видалити</a>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </div>
    <?php include 'includes/scripts.php'; ?>
</body>
</html>
