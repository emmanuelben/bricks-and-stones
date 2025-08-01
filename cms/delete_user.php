<?php
session_start();
require_once 'includes/db.php';
require_once 'auth.php';
require_once 'includes/helpers.php';


// ✅ Only admins can delete users
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Unauthorized access.'
    ];
    header('Location: users.php');
    exit;
}

// ✅ Validate user ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Invalid user ID.'
    ];
    header('Location: users.php');
    exit;
}

$id = (int) $_GET['id'];

// ✅ Prevent self-deletion
if ($_SESSION['user_id'] == $id) {
    $_SESSION['flash'] = [
        'type' => 'warning',
        'message' => 'You cannot delete your own account.'
    ];
    header('Location: users.php');
    exit;
}

// ✅ Check if user exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE id = ?");
$stmt->execute([$id]);
if (!$stmt->fetch()) {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'User not found.'
    ];
    header('Location: users.php');
    exit;
}

// ✅ Attempt to delete user
$delete = $pdo->prepare("DELETE FROM users WHERE id = ?");
if ($delete->execute([$id])) {
    $_SESSION['flash'] = [
        'type' => 'success',  // ✅ Use green success style
        'message' => 'User deleted successfully.'
    ];
} else {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Failed to delete user. Please try again.'
    ];
}

header('Location: users.php');
exit;
