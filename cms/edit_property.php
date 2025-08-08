<?php
require_once 'includes/db.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    die('Property ID is required.');
}

$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ?");
$stmt->execute([$id]);
$property = $stmt->fetch();

$images = $pdo->prepare("SELECT * FROM property_images WHERE property_id = ?");
$images->execute([$id]);
$images = $images->fetchAll();
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Property</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">
    <div class="max-w-3xl mx-auto mt-10 bg-white shadow-md rounded p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edit Property</h1>
            <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm">Logout</a>
        </div>

        <form action="save_property.php?id=<?= $id ?>" method="POST" enctype="multipart/form-data" class="space-y-4">
            <label class="block">
                <span class="text-gray-700 font-medium">Title</span>
                <input type="text" name="title" value="<?= htmlspecialchars($property['title']) ?>" required class="w-full p-2 border rounded">
            </label>

            <label class="block">
                <span class="text-gray-700 font-medium">Description</span>
                <textarea name="description" class="w-full p-2 border rounded" required><?= htmlspecialchars($property['description']) ?></textarea>
            </label>

            <label class="block">
                <span class="text-gray-700 font-medium">Price (₦)</span>
                <input type="number" name="price" value="<?= $property['price'] ?>" required class="w-full p-2 border rounded">
            </label>

            <label class="block">
                <span class="text-gray-700 font-medium">Address</span>
                <input type="text" name="address" value="<?= htmlspecialchars($property['address']) ?>" required class="w-full p-2 border rounded">
            </label>

            <div class="grid grid-cols-2 gap-4">
                <label class="block">
                    <span class="text-gray-700 font-medium">City</span>
                    <input type="text" name="city" value="<?= htmlspecialchars($property['city']) ?>" required class="w-full p-2 border rounded">
                </label>

                <label class="block">
                    <span class="text-gray-700 font-medium">State</span>
                    <input type="text" name="state" value="<?= htmlspecialchars($property['state']) ?>" required class="w-full p-2 border rounded">
                </label>
            </div>

            <label class="block">
                <span class="text-gray-700 font-medium">Property Type</span>
                <input type="text" name="type" value="<?= htmlspecialchars($property['type']) ?>" required class="w-full p-2 border rounded">
            </label>

            <div class="grid grid-cols-3 gap-4">
                <label class="block">
                    <span class="text-gray-700 font-medium">Bedrooms</span>
                    <input type="number" name="bedrooms" value="<?= $property['bedrooms'] ?>" class="w-full p-2 border rounded">
                </label>

                <label class="block">
                    <span class="text-gray-700 font-medium">Bathrooms</span>
                    <input type="number" name="bathrooms" value="<?= $property['bathrooms'] ?>" class="w-full p-2 border rounded">
                </label>

                <label class="block">
                    <span class="text-gray-700 font-medium">Size (sq ft)</span>
                    <input type="number" name="size" value="<?= $property['size'] ?>" class="w-full p-2 border rounded">
                </label>
            </div>

            <label class="block">
                <span class="text-gray-700 font-medium">Status</span>
                <select name="status" class="w-full p-2 border rounded">
                    <option value="for sale" <?= $property['status'] === 'for sale' ? 'selected' : '' ?>>For Sale</option>
                    <option value="sold" <?= $property['status'] === 'sold' ? 'selected' : '' ?>>Sold</option>
                    <option value="pending" <?= $property['status'] === 'pending' ? 'selected' : '' ?>>Pending</option>
                </select>
            </label>

            <!-- ✅ Mark as Popular Checkbox -->
            <label class="block">
                <input type="checkbox" name="is_popular" value="1" class="mr-2"
                    <?= $property['is_popular'] ? 'checked' : '' ?>>
                <span class="text-gray-700 font-medium">Mark as Popular</span>
            </label>

            <!-- ✅ Featured Image -->
            <div class="block">
                <span class="text-gray-700 font-medium">Current Featured Image</span>
                <div class="mb-2">
                    <?php if (!empty($property['featured_image'])): ?>
                        <img src="<?= htmlspecialchars($property['featured_image']) ?>" class="h-32 w-full object-cover rounded shadow">
                    <?php else: ?>
                        <p class="text-gray-500">No featured image uploaded.</p>
                    <?php endif; ?>
                </div>

                <label class="block">
                    <span class="text-gray-700 font-medium">Replace Featured Image</span>
                    <input type="file" name="featured_image" accept="image/*" class="w-full mt-1 p-2 border rounded">
                </label>
            </div>

            <!-- ✅ Additional Images -->
            <label class="block">
                <span class="text-gray-700 font-medium">Upload Additional Images</span>
                <input type="file" name="images[]" multiple accept="image/*" class="w-full p-2 border rounded">
                <small class="text-gray-500">You may upload multiple additional images.</small>
            </label>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Update Property
            </button>
        </form>

        <!-- ✅ Gallery Display -->
        <?php if ($images): ?>
            <div class="mt-8">
                <h2 class="text-lg font-semibold mb-3 text-gray-700">Gallery Images</h2>
                <div class="grid grid-cols-3 gap-4">
                    <?php foreach ($images as $img): ?>
                        <div class="relative group border rounded overflow-hidden shadow-sm">
                            <img src="<?= htmlspecialchars($img['image_path']) ?>" class="w-full h-32 object-cover">
                            <a href="delete_image.php?id=<?= $img['id'] ?>&property_id=<?= $id ?>"
                               onclick="return confirm('Delete this image?')"
                               class="absolute top-1 right-1 bg-red-600 text-white text-xs px-2 py-1 rounded opacity-80 group-hover:opacity-100">
                                Delete
                            </a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <br>
            <div class="mb-6">
                <a href="dashboard.php" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
                    ← Back to Dashboard
                </a>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
