<?php
require_once 'includes/db.php';

// Define test user details
$name = 'Test User';
$email = 'test@example.com';
$password = 'test123';  // Plain text
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);
$role = 'user';
$is_active = 1;

// Insert user into DB
try {
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active, created_at)
                           VALUES (?, ?, ?, ?, ?, NOW())");
    $stmt->execute([$name, $email, $hashedPassword, $role, $is_active]);
    echo "✅ Test user created successfully.<br>";
    echo "Email: <strong>$email</strong><br>Password: <strong>$password</strong>";
} catch (PDOException $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
