<?php
require_once 'config.php';
header('Content-Type: application/json');

try {
    $stmt = $pdo->query("SELECT * FROM medicines");
    $medicines = $stmt->fetchAll();
    echo json_encode(['status' => 'success', 'data' => $medicines]);
} catch (PDOException $e) {
    echo json_encode(['status' => 'error', 'message' => 'Failed to fetch medicines: ' . $e->getMessage()]);
}
?>
