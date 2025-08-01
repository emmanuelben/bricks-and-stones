<?php
require_once 'includes/db.php';

$name = 'Super Admin';
$email = 'admin@superadmin.com';
$password = password_hash('admin123', PASSWORD_DEFAULT); // Securely hashed
$role = 'admin';

try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active) VALUES (?, ?, ?, ?, 1)");
    $stmt->execute([$name, $email, $password, $role]);

    echo "✅ Admin user created.";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
