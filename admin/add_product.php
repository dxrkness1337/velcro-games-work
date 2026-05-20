<?php
session_start();
require_once '../php/db.php';
require_once 'require_admin.php';

$successMessage = '';
$errorMessage = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'];
    $description = $_POST['description'];
    $price = $_POST['price'];
    $category = $_POST['category'];
    $stock = $_POST['stock'];
    
    // Handle image upload
    $image = $_FILES['image'];
    $imagePath = '';
    
    if ($image['error'] === UPLOAD_ERR_OK) {
        $uploadDir = '../images/';
        $imagePath = $uploadDir . basename($image['name']);
        
        if (move_uploaded_file($image['tmp_name'], $imagePath)) {
            $imagePath = basename($image['name']);
        } else {
            $errorMessage = 'Помилка завантаження зображення';
        }
    } else {
        $imagePath = 'default.jpg'; // Default image
    }
    
    if (!$errorMessage) {
        try {
            $stmt = $pdo->prepare("INSERT INTO products (name, description, price, image, category, stock) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->execute([$name, $description, $price, $imagePath, $category, $stock]);
            $successMessage = 'Товар успішно додано!';
        } catch(PDOException $e) {
            $errorMessage = 'Помилка при додаванні товару: ' . $e->getMessage();
        }
    }
}
$adminNavActive = 'add_product';
$adminPageTitle = 'Додати товар';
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
                <h1>Додати новий товар</h1>
            </div>

            <?php if ($successMessage): ?>
            <div class="alert alert-success">
                <?php echo $successMessage; ?>
            </div>
            <?php endif; ?>
            
            <?php if ($errorMessage): ?>
            <div class="alert alert-error">
                <?php echo $errorMessage; ?>
            </div>
            <?php endif; ?>

            <section class="admin-section">
                <form method="POST" class="admin-form" enctype="multipart/form-data">
                    <div class="form-group">
                        <label for="name">Назва товару *</label>
                        <input type="text" id="name" name="name" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="description">Опис *</label>
                        <textarea id="description" name="description" rows="4" required></textarea>
                    </div>
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label for="price">Ціна (грн) *</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required>
                        </div>
                        
                        <div class="form-group">
                            <label for="stock">Кількість на складі *</label>
                            <input type="number" id="stock" name="stock" min="0" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label for="category">Категорія *</label>
                        <input type="text" id="category" name="category" list="categories" required>
                        <datalist id="categories">
                            <option value="Спорт">
                            <option value="Навчання">
                            <option value="Для дітей">
                            <option value="Конструктори">
                        </datalist>
                    </div>
                    
                    <div class="form-group">
                        <label for="image">Зображення</label>
                        <input type="file" id="image" name="image" accept="image/*">
                        <p class="form-hint">Якщо зображення не обрано, буде використано зображення за замовчуванням</p>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Додати товар</button>
                        <a href="dashboard.php" class="btn btn-secondary">Скасувати</a>
                    </div>
                </form>
            </section>
        </main>
    </div>
    <?php include 'includes/scripts.php'; ?>
</body>
</html>
