<?php
require_once 'includes/db.php';
require_once 'includes/helpers.php';
require_once 'auth.php';

session_start();

// Check if ID is provided
$propertyId = isset($_GET['id']) ? intval($_GET['id']) : null;

if (!$propertyId) {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Invalid property ID.'
    ];
    header('Location: dashboard.php');
    exit;
}

try {
    // Fetch property info before deletion for logging
    $stmt = $pdo->prepare("SELECT title FROM properties WHERE id = ?");
    $stmt->execute([$propertyId]);
    $property = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$property) {
        throw new Exception("Property not found.");
    }

    // Delete property images from DB and filesystem
    $stmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id = ?");
    $stmt->execute([$propertyId]);
    $images = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($images as $img) {
        $imagePath = $img['image_path'];
        if (file_exists($imagePath)) {
            unlink($imagePath); // delete file
        }
    }

    $pdo->prepare("DELETE FROM property_images WHERE property_id = ?")->execute([$propertyId]);

    // Delete the property
    $pdo->prepare("DELETE FROM properties WHERE id = ?")->execute([$propertyId]);

    // ✅ Log deletion
    log_action($pdo, $_SESSION['user_id'], 'property_deleted', "Deleted property ID $propertyId: {$property['title']}");

    $_SESSION['flash'] = [
        'type' => 'success',
        'message' => 'Property deleted successfully.'
    ];
    header('Location: dashboard.php');
    exit;

} catch (Exception $e) {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Error: ' . $e->getMessage()
    ];
    header('Location: dashboard.php');
    exit;
}
