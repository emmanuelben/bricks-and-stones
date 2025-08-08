<?php
require_once 'includes/db.php';
require_once 'includes/helpers.php';
session_start();

$isEdit = isset($_GET['id']);
$propertyId = $isEdit ? intval($_GET['id']) : null;

try {
    // Collect and sanitize form input
    $title       = $_POST['title'] ?? '';
    $description = $_POST['description'] ?? '';
    $price       = $_POST['price'] ?? 0;
    $address     = $_POST['address'] ?? '';
    $city        = $_POST['city'] ?? '';
    $state       = $_POST['state'] ?? '';
    $type        = $_POST['type'] ?? '';
    $bedrooms    = $_POST['bedrooms'] ?? 0;
    $bathrooms   = $_POST['bathrooms'] ?? 0;
    $size        = $_POST['size'] ?? 0;
    $status      = $_POST['status'] ?? 'for sale';

    // ✅ NEW: Handle is_popular checkbox
    $isPopular   = isset($_POST['is_popular']) ? 1 : 0;

    $uploadDir = 'uploads/';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $featuredImagePath = null;
    if (!empty($_FILES['featured_image']['name'])) {
        $featuredTmp  = $_FILES['featured_image']['tmp_name'];
        $featuredName = basename($_FILES['featured_image']['name']);
        $extension    = strtolower(pathinfo($featuredName, PATHINFO_EXTENSION));
        $allowed = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($extension, $allowed)) {
            $uniqueName = uniqid('img_', true) . '.' . $extension;
            $targetPath = $uploadDir . $uniqueName;

            if (move_uploaded_file($featuredTmp, $targetPath)) {
                $featuredImagePath = $targetPath;
            }
        }
    }

    // ✅ Insert or Update Property
    if ($isEdit) {
        if ($featuredImagePath) {
            $stmt = $pdo->prepare("UPDATE properties SET title=?, description=?, price=?, address=?, city=?, state=?, type=?, bedrooms=?, bathrooms=?, size=?, status=?, featured_image=?, is_popular=? WHERE id=?");
            $stmt->execute([$title, $description, $price, $address, $city, $state, $type, $bedrooms, $bathrooms, $size, $status, $featuredImagePath, $isPopular, $propertyId]);
        } else {
            $stmt = $pdo->prepare("UPDATE properties SET title=?, description=?, price=?, address=?, city=?, state=?, type=?, bedrooms=?, bathrooms=?, size=?, status=?, is_popular=? WHERE id=?");
            $stmt->execute([$title, $description, $price, $address, $city, $state, $type, $bedrooms, $bathrooms, $size, $status, $isPopular, $propertyId]);
        }

        log_action($pdo, $_SESSION['user_id'], 'property_updated', "Updated property ID $propertyId: $title");

    } else {
        $stmt = $pdo->prepare("INSERT INTO properties (title, description, price, address, city, state, type, bedrooms, bathrooms, size, status, featured_image, is_popular) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->execute([$title, $description, $price, $address, $city, $state, $type, $bedrooms, $bathrooms, $size, $status, $featuredImagePath, $isPopular]);
        $propertyId = $pdo->lastInsertId();

        log_action($pdo, $_SESSION['user_id'], 'property_added', "Added property ID $propertyId: $title");
    }

    // ✅ Gallery Image Upload
    if (!empty($_FILES['images']['name'][0])) {
        foreach ($_FILES['images']['tmp_name'] as $key => $tmpName) {
            $originalName = basename($_FILES['images']['name'][$key]);
            $extension = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowedExtensions = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($extension, $allowedExtensions)) continue;

            $uniqueName = uniqid('img_', true) . '.' . $extension;
            $targetPath = $uploadDir . $uniqueName;

            if (move_uploaded_file($tmpName, $targetPath)) {
                $pdo->prepare("INSERT INTO property_images (property_id, image_path) VALUES (?, ?)")->execute([$propertyId, $targetPath]);
            }
        }
    }

    header("Location: dashboard.php?success=1");
    exit;

} catch (Exception $e) {
    $errorMessage = $e->getMessage();
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Error Saving Property</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-50 h-screen flex items-center justify-center">
    <div class="bg-white shadow-lg p-6 rounded max-w-md text-center">
        <h1 class="text-2xl font-bold text-red-600 mb-4">Something went wrong</h1>
        <p class="text-gray-700"><?= htmlspecialchars($errorMessage ?? 'Unknown error') ?></p>
        <a href="javascript:history.back()" class="mt-4 inline-block text-blue-600 hover:underline">Go back</a>
    </div>
</body>
</html>
