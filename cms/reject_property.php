<?php
require_once 'auth.php';
require_once 'includes/db.php';

$id = $_GET['id'] ?? 0;
$reason = $_GET['reason'] ?? null;

if (!$id || !is_numeric($id)) {
    die("Invalid property ID.");
}

try {
    // Start transaction
    $pdo->beginTransaction();

    // Fetch for logging
    $stmt = $pdo->prepare("SELECT id FROM properties WHERE id = ? AND status = 'pending'");
    $stmt->execute([$id]);
    $property = $stmt->fetch();

    if (!$property) {
        throw new Exception("Property not found or already processed.");
    }

    // Log rejection (must happen before deletion because of foreign key)
    $logStmt = $pdo->prepare("INSERT INTO rejection_logs (property_id, admin_username, reason) VALUES (?, ?, ?)");
    $logStmt->execute([
        $id,
        $_SESSION['admin_user'] ?? 'unknown',
        $reason ?? 'No reason provided'
    ]);

    // Delete the property
    $deleteStmt = $pdo->prepare("DELETE FROM properties WHERE id = ?");
    $deleteStmt->execute([$id]);

    // Commit if both succeed
    $pdo->commit();

    header("Location: external_properties.php?rejected=1");
    exit;

} catch (Exception $e) {
    // Roll back on error
    if ($pdo->inTransaction()) {
        $pdo->rollBack();
    }
    die("Error rejecting property: " . $e->getMessage());
}
