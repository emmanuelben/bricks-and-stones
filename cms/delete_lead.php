<?php
require_once 'includes/db.php';
require_once 'auth.php';

// Validate and sanitize ID
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header('Location: leads.php?error=invalid');
    exit;
}

$id = (int) $_GET['id'];

// Delete the lead
$stmt = $pdo->prepare("DELETE FROM leads WHERE id = ?");
if ($stmt->execute([$id])) {
    header('Location: leads.php?deleted=1');
} else {
    header('Location: leads.php?error=delete_failed');
}
exit;
