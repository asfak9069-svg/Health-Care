<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['status' => 'unauthorized']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['medicine_id'] ?? 0;
    $name = $_POST['name'] ?? '';
    $price = $_POST['price'] ?? 0;
    $quantity = $_POST['quantity'] ?? 0;
    $description = $_POST['description'] ?? '';

    try {
        // Fetch current image
        $stmt = $pdo->prepare("SELECT image FROM medicines WHERE medicine_id = ?");
        $stmt->execute([$id]);
        $currentImage = $stmt->fetchColumn();
        $imagePath = $currentImage;

        // Handle Image Upload if new file provided
        if (isset($_FILES['image']) && $_FILES['image']['error'] === 0) {
            $uploadDir = '../frontend/uploads/';
            if (!is_dir($uploadDir)) mkdir($uploadDir, 0777, true);
            
            $fileName = time() . '_' . basename($_FILES['image']['name']);
            $targetPath = $uploadDir . $fileName;
            
            if (move_uploaded_file($_FILES['image']['tmp_name'], $targetPath)) {
                $imagePath = 'uploads/' . $fileName;
                // Optionally delete old file if it was also an upload
                if ($currentImage && strpos($currentImage, 'uploads/') === 0 && file_exists('../frontend/' . $currentImage)) {
                    unlink('../frontend/' . $currentImage);
                }
            }
        }

        $stmt = $pdo->prepare("UPDATE medicines SET name = ?, price = ?, quantity = ?, image = ?, description = ? WHERE medicine_id = ?");
        $stmt->execute([$name, $price, $quantity, $imagePath, $description, $id]);
        echo json_encode(['status' => 'success', 'message' => 'Medicine updated successfully']);
    } catch (PDOException $e) {
        echo json_encode(['status' => 'error', 'message' => 'Update failed: ' . $e->getMessage()]);
    }
}
?>
