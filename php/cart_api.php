<?php
session_start();
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

$data = json_decode(file_get_contents('php://input'), true) ?? [];
$action = $data['action'] ?? '';

function cartResponse(PDO $pdo): array
{
    $items = [];
    $subtotal = 0;

    if (!empty($_SESSION['cart'])) {
        $ids = array_keys($_SESSION['cart']);
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $stmt = $pdo->prepare("SELECT * FROM products WHERE id IN ($placeholders) AND is_deleted = 0");
        $stmt->execute($ids);
        $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

        foreach ($products as $product) {
            $id = (int)$product['id'];
            $qty = (int)($_SESSION['cart'][$id] ?? 0);
            if ($qty <= 0) {
                continue;
            }
            $line = (float)$product['price'] * $qty;
            $subtotal += $line;
            $items[] = [
                'id' => $id,
                'name' => $product['name'],
                'image' => $product['image'],
                'price' => (float)$product['price'],
                'quantity' => $qty,
                'max' => (int)$product['stock'],
                'line_total' => $line,
            ];
        }
    }

    return [
        'success' => true,
        'items' => $items,
        'subtotal' => $subtotal,
        'cart_count' => array_sum($_SESSION['cart']),
        'is_empty' => empty($items),
    ];
}

if ($action === 'update') {
    $productId = (int)($data['product_id'] ?? 0);
    $quantity = (int)($data['quantity'] ?? 0);

    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ? AND is_deleted = 0');
    $stmt->execute([$productId]);
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$product) {
        unset($_SESSION['cart'][$productId]);
        echo json_encode(['success' => false, 'message' => 'Товар недоступний або видалений']);
        exit;
    }

    if ($quantity <= 0) {
        unset($_SESSION['cart'][$productId]);
    } else {
        $_SESSION['cart'][$productId] = min($quantity, (int)$product['stock']);
    }

    echo json_encode(cartResponse($pdo));
    exit;
}

if ($action === 'remove') {
    $productId = (int)($data['product_id'] ?? 0);
    unset($_SESSION['cart'][$productId]);
    echo json_encode(cartResponse($pdo));
    exit;
}

if ($action === 'clear') {
    $_SESSION['cart'] = [];
    $resp = cartResponse($pdo);
    $resp['success'] = true;
    echo json_encode($resp);
    exit;
}

echo json_encode(['success' => false, 'message' => 'Unknown action']);
