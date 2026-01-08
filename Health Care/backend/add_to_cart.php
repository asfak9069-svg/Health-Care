<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['status' => 'unauthorized', 'message' => 'Please login first']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $userId = $_SESSION['user_id'];
    $medicineId = $_POST['medicine_id'] ?? 0;
    $quantity = $_POST['quantity'] ?? 1;

    if ($medicineId <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Invalid medicine ID']);
        exit;
    }

    // Check if medicine exists and has stock
    $stmt = $pdo->prepare("SELECT quantity FROM medicines WHERE medicine_id = ?");
    $stmt->execute([$medicineId]);
    $medicine = $stmt->fetch();

    if (!$medicine) {
        echo json_encode(['status' => 'error', 'message' => 'Medicine not found']);
        exit;
    }

    if ($medicine['quantity'] < $quantity) {
        echo json_encode(['status' => 'error', 'message' => 'Not enough stock available']);
        exit;
    }

    // Check if already in cart
    $stmt = $pdo->prepare("SELECT cart_id, quantity FROM cart WHERE user_id = ? AND medicine_id = ?");
    $stmt->execute([$userId, $medicineId]);
    $item = $stmt->fetch();

    if ($item) {
        // Update quantity
        $newQty = $item['quantity'] + $quantity;
        $stmt = $pdo->prepare("UPDATE cart SET quantity = ? WHERE cart_id = ?");
        $stmt->execute([$newQty, $item['cart_id']]);
    } else {
        // Insert new item
        $stmt = $pdo->prepare("INSERT INTO cart (user_id, medicine_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$userId, $medicineId, $quantity]);
    }

    echo json_encode(['status' => 'success', 'message' => 'Item added to cart']);
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
