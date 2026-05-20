<?php
/**
 * Одноразове оновлення демо-дат (2026) та локації в існуючій БД.
 * Запуск: http://localhost:8000/php/patch_dates_2026.php
 */
require_once __DIR__ . '/db.php';

header('Content-Type: text/plain; charset=utf-8');

try {
    $pdo->exec("UPDATE users SET created_at = '2026-03-12 10:00:00' WHERE username = 'admin'");

    $orderDates = [
        1 => '2026-05-17 17:43:00',
        2 => '2026-05-16 14:20:00',
        3 => '2026-05-15 11:05:00',
        4 => '2026-05-14 09:30:00',
    ];

    foreach ($orderDates as $id => $dt) {
        $stmt = $pdo->prepare('UPDATE orders SET created_at = ? WHERE id = ?');
        $stmt->execute([$dt, $id]);
    }

    $stmt = $pdo->query('SELECT id FROM orders ORDER BY id ASC');
    $ids = $stmt->fetchAll(PDO::FETCH_COLUMN);
    $fallback = [
        '2026-05-17 17:43:00',
        '2026-05-16 14:20:00',
        '2026-05-15 11:05:00',
        '2026-05-14 09:30:00',
        '2026-05-13 16:55:00',
        '2026-05-12 10:15:00',
    ];
    foreach ($ids as $i => $orderId) {
        if (isset($orderDates[$orderId])) {
            continue;
        }
        $dt = $fallback[$i % count($fallback)];
        $upd = $pdo->prepare('UPDATE orders SET created_at = ? WHERE id = ?');
        $upd->execute([$dt, $orderId]);
    }

    echo "OK: дати користувачів і замовлень оновлено на 2026.\n";
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Помилка: ' . $e->getMessage();
}
