<?php
require_once 'includes/db.php';
require_once 'auth.php';

if (isset($_GET['id'], $_GET['property_id'])) {
    $imageId = intval($_GET['id']);
    $propertyId = intval($_GET['property_id']);

    // Get image path
    $stmt = $pdo->prepare("SELECT image_path FROM property_images WHERE id = ?");
    $stmt->execute([$imageId]);
    $image = $stmt->fetch();

    if ($image && file_exists($image['image_path'])) {
        unlink($image['image_path']);
    }

    // Delete from DB
    $pdo->prepare("DELETE FROM property_images WHERE id = ?")->execute([$imageId]);

    header("Location: edit_property.php?id=$propertyId");
    exit;
}

header("Location: dashboard.php");
exit;
