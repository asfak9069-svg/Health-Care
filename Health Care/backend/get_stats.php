<?php
require_once 'config.php';
session_start();
header('Content-Type: application/json');

if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['status' => 'unauthorized']);
    exit;
}

try {
    $totalMeds = $pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
    $lowStock = $pdo->query("SELECT COUNT(*) FROM medicines WHERE quantity < 10")->fetchColumn();
    $recentOrders = $pdo->query("SELECT COUNT(*) FROM orders WHERE order_date >= DATE_SUB(NOW(), INTERVAL 7 DAY)")->fetchColumn();

    echo json_encode([
        'status' => 'success',
        'totalMeds' => $totalMeds,
        'lowStock' => $lowStock,
        'recentOrders' => $recentOrders
    ]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => $e->getMessage()]);
}
?>
