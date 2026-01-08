<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'unauthorized']);
    exit;
}

$orderId = $_GET['order_id'] ?? 0;
$userId = $_SESSION['user_id'];

try {
    // Fetch order details
    $stmt = $pdo->prepare("
        SELECT o.*, u.name as customer_name, u.email 
        FROM orders o 
        JOIN users u ON o.user_id = u.user_id 
        WHERE o.order_id = ? AND (o.user_id = ? OR ? = 'admin')
    ");
    $stmt->execute([$orderId, $userId, $_SESSION['role']]);
    $order = $stmt->fetch();

    if (!$order) {
        throw new Exception("Order not found");
    }

    // Fetch order items
    $stmt = $pdo->prepare("
        SELECT oi.*, m.name as medicine_name 
        FROM order_items oi 
        JOIN medicines m ON oi.medicine_id = m.medicine_id 
        WHERE oi.order_id = ?
    ");
    $stmt->execute([$orderId]);
    $items = $stmt->fetchAll();

    echo json_encode([
        'status' => 'success',
        'order' => $order,
        'items' => $items
    ]);

} catch (Exception $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
