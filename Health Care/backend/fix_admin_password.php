<?php
require_once 'config.php';

$password = 'admin123';
$email = 'admin@pharmacy.com';
$hashed = password_hash($password, PASSWORD_BCRYPT);

try {
    $stmt = $pdo->prepare("UPDATE users SET password = ? WHERE email = ?");
    $stmt->execute([$hashed, $email]);
    
    if ($stmt->rowCount() > 0) {
        echo "Admin password updated successfully to 'admin123'!";
    } else {
        // Try inserting if not exists
        $stmt = $pdo->prepare("INSERT IGNORE INTO users (name, email, password, role) VALUES ('Admin', ?, ?, 'admin')");
        $stmt->execute([$email, $hashed]);
        echo "Admin user created successfully with password 'admin123'!";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
