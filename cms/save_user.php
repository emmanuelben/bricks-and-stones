<?php
require_once 'includes/db.php';
require_once 'auth.php';
require_once 'includes/helpers.php';

session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: users.php');
    exit;
}

$id = $_POST['id'] ?? null;
$name = trim($_POST['name'] ?? '');
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'user';

// Validate input
if (empty($name) || empty($email) || (!$id && empty($password))) {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Please fill in all required fields.'
    ];
    header('Location: user_form.php' . ($id ? "?id=$id" : ''));
    exit;
}

try {
    // Check for email duplication
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
    $stmt->execute([$email, $id ?? 0]);
    if ($stmt->fetch()) {
        $_SESSION['flash'] = [
            'type' => 'danger',
            'message' => 'Email is already in use by another user.'
        ];
        header('Location: user_form.php' . ($id ? "?id=$id" : ''));
        exit;
    }

    if ($id) {
        // Update user
        $stmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, role = ? WHERE id = ?");
        $stmt->execute([$name, $email, $role, $id]);

        // Log the update action
        log_action($pdo, $_SESSION['user_id'], 'Update User', "Updated user with ID $id");

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'User updated successfully.'
        ];
    } else {
        // Create user
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO users (name, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $hashedPassword, $role]);

        // Log the creation action
        log_action($pdo, $_SESSION['user_id'], 'Create User', "Created new user with email $email");

        $_SESSION['flash'] = [
            'type' => 'success',
            'message' => 'User created successfully.'
        ];
    }

    header('Location: users.php');
    exit;

} catch (Exception $e) {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'An unexpected error occurred. Please try again.'
    ];
    header('Location: user_form.php' . ($id ? "?id=$id" : ''));
    exit;
}
