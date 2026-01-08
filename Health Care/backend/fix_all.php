<?php
require_once 'config.php';

echo "<h1>System Repair Tool</h1>";

try {
    // 1. Reset Users
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE users;");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");

    $adminEmail = 'admin@pharmacy.com';
    $adminPass = 'admin123';
    $adminHash = password_hash($adminPass, PASSWORD_BCRYPT);

    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES ('Admin', ?, ?, 'admin')");
    $stmt->execute([$adminEmail, $adminHash]);

    echo "<p style='color: green;'>✅ User table reset. Admin created: <b>$adminEmail</b> / <b>$adminPass</b></p>";

    // 2. Check Medicines
    $count = $pdo->query("SELECT COUNT(*) FROM medicines")->fetchColumn();
    if ($count == 0) {
        $medicines = [
            ['Paracetamol', 5.50, 100, 'https://images.unsplash.com/photo-1584308666744-24d5c474f2ae?auto=format&fit=crop&w=300&q=80', 'Effective pain relief and fever reducer.'],
            ['Amoxicillin', 12.99, 50, 'https://images.unsplash.com/photo-1626411559858-f7166060934f?auto=format&fit=crop&w=300&q=80', 'Antibiotic used to treat a variety of bacterial infections.'],
            ['Vitamin C', 8.00, 200, 'https://images.unsplash.com/photo-1616671285412-87a38758d447?auto=format&fit=crop&w=300&q=80', 'Essential nutrient for immune support and overall health.']
        ];
        $stmt = $pdo->prepare("INSERT INTO medicines (name, price, quantity, image, description) VALUES (?, ?, ?, ?, ?)");
        foreach ($medicines as $med) { $stmt->execute($med); }
        echo "<p style='color: green;'>✅ Sample medicines added.</p>";
    } else {
        echo "<p>ℹ️ Medicines already exist ($count items).</p>";
    }

    echo "<h3>System is now ready.</h3>";
    echo "<a href='../frontend/login.html'>Go to Login Page</a>";

} catch (Exception $e) {
    echo "<p style='color: red;'>❌ Error during repair: " . $e->getMessage() . "</p>";
}
?>
