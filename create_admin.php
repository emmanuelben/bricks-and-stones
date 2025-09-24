<?php
require_once 'cms/includes/db.php';

// Admin user details
$name = 'Admin';
$email = 'admin@bricksandtowers.com';  // Change this
$password = 'Akinola$2583#';      // Change this
$role = 'admin';

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

try {
    // Insert admin user
    $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role, is_active) VALUES (?, ?, ?, ?, 1)");
    $stmt->execute([$name, $email, $hashedPassword, $role]);
    
    echo "✅ Admin user created successfully!<br>";
    echo "Email: $email<br>";
    echo "Password: $password<br>";
    echo "<br>You can now login to: <a href='cms/login.php'>cms/login.php</a>";
    
} catch (Exception $e) {
    echo "❌ Error: " . $e->getMessage();
}
?>
