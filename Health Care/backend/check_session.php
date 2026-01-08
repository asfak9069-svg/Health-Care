<?php
session_start();
header('Content-Type: application/json');

if (isset($_SESSION['user_id'])) {
    echo json_encode([
        'status' => 'logged_in',
        'user_id' => $_SESSION['user_id'],
        'name' => $_SESSION['name'],
        'role' => $_SESSION['role']
    ]);
} else {
    echo json_encode(['status' => 'logged_out']);
}
?>
