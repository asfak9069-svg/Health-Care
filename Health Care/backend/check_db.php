<?php
require_once 'config.php';

echo "<h2>Database Check</h2>";

try {
    $stmt = $pdo->query("SELECT user_id, name, email, role, SUBSTRING(password, 1, 10) as pass_start FROM users");
    $users = $stmt->fetchAll();
    
    if (empty($users)) {
        echo "No users found in the database.";
    } else {
        echo "<table border='1'><tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Pass Start</th></tr>";
        foreach ($users as $u) {
            echo "<tr><td>{$u['user_id']}</td><td>{$u['name']}</td><td>{$u['email']}</td><td>{$u['role']}</td><td>{$u['pass_start']}...</td></tr>";
        }
        echo "</table>";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>
