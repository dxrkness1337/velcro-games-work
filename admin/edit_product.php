<?php
session_start();
require_once '../php/db.php';
require_once '../php/helpers.php';
require_once 'require_admin.php';

$productId = (int)($_GET['id'] ?? 0);
if ($productId <= 0) {
    header('Location: manage_products.php');
    exit;
}

$active = sqlProductActive();
$stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND {$active}");
$stmt->execute([$productId]);
$product = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$product) {
    header('Location: manage_products.php');
    exit;
}

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    $price = (float)($_POST['price'] ?? 0);
    $category = trim($_POST['category'] ?? '');
    $stock = (int)($_POST['stock'] ?? 0);
    $imagePath = $product['image'];

    if ($name === '' || $description === '' || $category === '') {
        $errorMessage = 'Заповніть обов\'язкові поля';
    } else {
        $image = $_FILES['image'] ?? null;
        if ($image && ($image['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $uploadDir = '../images/';
            $target = $uploadDir . basename($image['name']);
            if (move_uploaded_file($image['tmp_name'], $target)) {
                $imagePath = basename($image['name']);
            } else {
                $errorMessage = 'Помилка завантаження зображення';
            }
        }

        if (!$errorMessage) {
            try {
                $stmt = $pdo->prepare(
                    'UPDATE products SET name = ?, description = ?, price = ?, image = ?, category = ?, stock = ? WHERE id = ?'
                );
                $stmt->execute([$name, $description, $price, $imagePath, $category, $stock, $productId]);
                $successMessage = 'Товар успішно оновлено!';

                $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ? AND {$active}");
                $stmt->execute([$productId]);
                $product = $stmt->fetch(PDO::FETCH_ASSOC);
            } catch (PDOException $e) {
                $errorMessage = 'Помилка при оновленні: ' . $e->getMessage();
            }
        }
    }
}

$adminNavActive = 'manage_products';
$adminPageTitle = 'Редагувати товар';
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
                <h1>Редагувати товар</h1>
                <a href="manage_products.php" class="btn btn-secondary">← До списку</a>
            </div>

            <?php if ($successMessage): ?>
            <div class="alert alert-success"><?php echo htmlspecialchars($successMessage); ?></div>
            <?php endif; ?>

            <?php if ($errorMessage): ?>
            <div class="alert alert-error"><?php echo htmlspecialchars($errorMessage); ?></div>
            <?php endif; ?>

            <section class="admin-section">
                <form method="POST" class="admin-form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Назва товару *</label>
                        <input type="text" id="name" name="name" required
                               value="<?php echo htmlspecialchars($product['name']); ?>">
                    </div>

                    <div class="form-group">
                        <label for="description">Опис *</label>
                        <textarea id="description" name="description" rows="4" required><?php echo htmlspecialchars($product['description']); ?></textarea>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Ціна (грн) *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required
                                   value="<?php echo htmlspecialchars($product['price']); ?>">
                        </div>
                        <div class="form-group">
                            <label for="stock">Кількість на складі *</label>
                            <input type="number" id="stock" name="stock" min="0" required
                                   value="<?php echo (int)$product['stock']; ?>">
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="category">Категорія *</label>
                        <input type="text" id="category" name="category" list="categories" required
                               value="<?php echo htmlspecialchars($product['category']); ?>">
                        <datalist id="categories">
                            <option value="Спорт">
                            <option value="Навчання">
                            <option value="Для дітей">
                            <option value="Конструктори">
                        </datalist>
                    </div>

                    <div class="form-group">
                        <label>Поточне зображення</label>
                        <img src="../images/<?php echo htmlspecialchars($product['image']); ?>"
                             alt="" class="table-image" style="width:80px;height:80px;">
                    </div>

                    <div class="form-group">
                        <label for="image">Нове зображення (необов'язково)</label>
                        <input type="file" id="image" name="image" accept="image/*">
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Зберегти зміни</button>
                        <a href="manage_products.php" class="btn btn-secondary">Скасувати</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
    <?php include 'includes/scripts.php'; ?>
</body>
</html>
