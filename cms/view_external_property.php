<?php
require_once 'auth.php';
require_once 'includes/db.php';

$id = $_GET['id'] ?? 0;

// Fetch property details
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? AND status = 'pending'");
$stmt->execute([$id]);
$property = $stmt->fetch();

if (!$property) {
    http_response_code(404);
    echo "<h1 class='text-center mt-10 text-red-600'>Property not found or already processed.</h1>";
    exit;
}

// Fetch all uploaded images
$imgStmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id = ?");
$imgStmt->execute([$property['id']]);
$propertyImages = $imgStmt->fetchAll(PDO::FETCH_COLUMN);
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>View Property</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">

<div class="max-w-4xl mx-auto p-6 mt-10 bg-white dark:bg-gray-800 rounded shadow">

    <h1 class="text-2xl font-bold mb-4">📋 Property Preview</h1>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <h2 class="font-semibold text-lg mb-2">Title:</h2>
            <p><?= htmlspecialchars($property['title']) ?></p>

            <h2 class="font-semibold text-lg mt-4 mb-2">Description:</h2>
            <p><?= nl2br(htmlspecialchars($property['description'])) ?></p>

            <h2 class="font-semibold text-lg mt-4 mb-2">Address:</h2>
            <p><?= htmlspecialchars($property['address']) ?>, <?= htmlspecialchars($property['city']) ?>, <?= htmlspecialchars($property['state']) ?></p>

            <h2 class="font-semibold text-lg mt-4 mb-2">Type:</h2>
            <p><?= htmlspecialchars($property['type']) ?></p>

            <h2 class="font-semibold text-lg mt-4 mb-2">Size:</h2>
            <p><?= htmlspecialchars($property['size']) ?> sq ft</p>

            <h2 class="font-semibold text-lg mt-4 mb-2">Bedrooms / Bathrooms:</h2>
            <p><?= $property['bedrooms'] ?> bed(s), <?= $property['bathrooms'] ?> bath(s)</p>

            <h2 class="font-semibold text-lg mt-4 mb-2">Price:</h2>
            <p class="text-green-600 font-bold">₦<?= number_format($property['price']) ?></p>
        </div>

        <div>
            <h2 class="font-semibold text-lg mb-2">Uploaded Images:</h2>
            <div class="grid grid-cols-2 gap-2">
                <?php if (!empty($propertyImages)): ?>
                    <?php foreach ($propertyImages as $img): ?>
                        <img src="uploads/<?= htmlspecialchars($img) ?>" class="rounded shadow w-full object-cover h-32">
                    <?php endforeach; ?>
                <?php elseif (!empty($property['featured_image'])): ?>
                    <img src="uploads/<?= htmlspecialchars($property['featured_image']) ?>" class="rounded shadow w-full object-cover h-32">
                <?php else: ?>
                    <p class="italic text-gray-500">No images uploaded.</p>
                <?php endif; ?>
            </div>

            <h2 class="font-semibold text-lg mt-6 mb-2">Submitted By:</h2>
            <p><strong>Name:</strong> <?= htmlspecialchars($property['name'] ?? 'N/A') ?></p>
            <p><strong>Email:</strong> <?= htmlspecialchars($property['email'] ?? 'N/A') ?></p>
            <p><strong>Phone:</strong> <?= htmlspecialchars($property['phone'] ?? 'N/A') ?></p>
        </div>
    </div>

    <div class="flex justify-end mt-8 space-x-4">
        <a href="approve_property.php?id=<?= $property['id'] ?>"
           class="px-5 py-2 bg-green-600 text-white rounded hover:bg-green-700"
           onclick="return confirm('Approve this property?')">Approve</a>

        <a href="reject_property.php?id=<?= $property['id'] ?>"
           class="px-5 py-2 bg-red-600 text-white rounded hover:bg-red-700"
           onclick="return confirm('Reject this property?')">Reject</a>   

        <a href="dashboard.php" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
            ← Back to Dashboard
        </a>
    </div>
</div>

</body>
</html>
