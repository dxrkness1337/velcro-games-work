<?php
/**
 * Міграція: поле is_deleted для м'якого видалення товарів.
 * Запуск: http://localhost:8000/php/migrate_products_soft_delete.php
 */
require_once __DIR__ . '/db.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    $col = $pdo->query("SHOW COLUMNS FROM products LIKE 'is_deleted'")->fetch();
    if (!$col) {
        $pdo->exec('ALTER TABLE products ADD COLUMN is_deleted TINYINT(1) NOT NULL DEFAULT 0 AFTER stock');
        $pdo->exec('CREATE INDEX idx_products_is_deleted ON products (is_deleted)');
        echo "OK: колонку is_deleted додано.\n";
    } else {
        echo "OK: колонка is_deleted вже існує.\n";
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Помилка: ' . $e->getMessage();
}
