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
    
    $stmt = $pdo->prepare("DELETE FROM medicines WHERE medicine_id = ?");
    $stmt->execute([$id]);
    
    echo json_encode(['status' => 'success']);
}
?>
