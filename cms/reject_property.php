<?php
require_once 'auth.php';
require_once 'includes/db.php';

$id = $_GET['id'] ?? 0;
$reason = $_GET['reason'] ?? null;

if (!$id || !is_numeric($id)) {
    die("Invalid property ID.");
}

// Fetch for logging before deletion
$stmt = $pdo->prepare("SELECT id FROM properties WHERE id = ? AND status = 'pending'");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) {
    die("Property not found or already processed.");
}

// Delete the property
$deleteStmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
$deleteStmt->execute([$id]);

if ($deleteStmt->rowCount()) {
    // Log rejection
    $logStmt = $pdo->prepare("INSERT INTO rejection_logs (property_id, admin_username, reason) VALUES (?, ?, ?)");
    $logStmt->execute([$id, $_SESSION['admin_user'] ?? 'unknown', $reason]);

    header("Location: external-properties.php?rejected=1");
    exit;
} else {
    die("Deletion failed.");
}
