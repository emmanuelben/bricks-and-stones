<?php
require_once 'auth.php';
require_once 'includes/db.php';

$id = $_GET['id'] ?? 0;

if ($id) {
    $stmt = $pdo->prepare("UPDATE properties SET status = 'for sale' WHERE id = ? AND status = 'pending'");
    $stmt->execute([$id]);
}

header("Location: external_properties.php");
exit;