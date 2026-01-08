<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'unauthorized']);
    exit;
}

$userId = $_SESSION['user_id'];

try {
    $pdo->beginTransaction();

    // 1. Get cart items
    $stmt = $pdo->prepare("
        SELECT c.*, m.price, m.quantity as stock 
        FROM cart c 
        JOIN medicines m ON c.medicine_id = m.medicine_id 
        WHERE c.user_id = ?
    ");
    $stmt->execute([$userId]);
    $cartItems = $stmt->fetchAll();

    if (empty($cartItems)) {
        throw new Exception("Cart is empty");
    }

    $totalAmount = 0;
    foreach ($cartItems as $item) {
        if ($item['stock'] < $item['quantity']) {
            throw new Exception("Insufficient stock for one or more items");
        }
        $totalAmount += $item['price'] * $item['quantity'];
    }

    // 2. Create Order
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount) VALUES (?, ?)");
    $stmt->execute([$userId, $totalAmount]);
    $orderId = $pdo->lastInsertId();

    // 3. Move items to order_items and update stock
    $insertItemStmt = $pdo->prepare("INSERT INTO order_items (order_id, medicine_id, quantity, price) VALUES (?, ?, ?, ?)");
    $updateStockStmt = $pdo->prepare("UPDATE medicines SET quantity = quantity - ? WHERE medicine_id = ?");

    foreach ($cartItems as $item) {
        $insertItemStmt->execute([$orderId, $item['medicine_id'], $item['quantity'], $item['price']]);
        $updateStockStmt->execute([$item['quantity'], $item['medicine_id']]);
    }

    // 4. Clear cart
    $stmt = $pdo->prepare("DELETE FROM cart WHERE user_id = ?");
    $stmt->execute([$userId]);

    $pdo->commit();
    echo json_encode(['status' => 'success', 'order_id' => $orderId]);

} catch (Exception $e) {
    $pdo->rollBack();
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
