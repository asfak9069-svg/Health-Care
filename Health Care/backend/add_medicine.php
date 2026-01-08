<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['status' => 'unauthorized', 'message' => 'Admin access required']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;
    $description = $_POST['description'] ?? '';
    $imagePath = '';

    // Handle Image Upload
    if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
        $uploadDir = '../frontend/uploads/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
        
        $fileName = time() . '_' . basename($_FILES['image']['name']);
        $targetPath = $uploadDir . $fileName;
        
        if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
            $imagePath = 'uploads/' . $fileName;
        }
    }

    if (empty($name) || $price <= 0) {
        echo json_encode(['status' => 'error', 'message' => 'Name and valid price are required']);
        exit;
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO medicines (name, price, quantity, image, description) VALUES (?, ?, ?, ?, ?)");
        $stmt->execute([$name, $price, $quantity, $imagePath, $description]);
        echo json_encode(['status' => 'success', 'message' => 'Medicine added successfully']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add medicine: ' . $e->getMessage()]);
    }
}
?>
