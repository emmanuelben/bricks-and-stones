<?php require_once 'auth.php';
if ($_SESSION['user_role'] !== 'admin') {
    die('Access denied.');
}

require_once 'includes/helpers.php';
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Property</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-100 font-sans leading-normal tracking-normal">
    <div class="max-w-3xl mx-auto p-6 bg-white shadow-md mt-10 rounded-xl">
        <h1 class="text-2xl font-bold mb-6">Add Property</h1>

        <form action="save_property.php" method="POST" enctype="multipart/form-data" class="space-y-4">

            <label class="block">
                <span class="text-gray-700 font-medium">Title</span>
                <input type="text" name="title" required class="w-full p-2 border rounded" placeholder="Title">
            </label>

            <label class="block">
                <span class="text-gray-700 font-medium">Description</span>
                <textarea name="description" required class="w-full p-2 border rounded" placeholder="Property details"></textarea>
            </label>

            <label class="block">
                <span class="text-gray-700 font-medium">Price (₦)</span>
                <input type="number" name="price" required class="w-full p-2 border rounded" placeholder="e.g. 15000000">
            </label>

            <label class="block">
                <span class="text-gray-700 font-medium">Address</span>
                <input type="text" name="address" required class="w-full p-2 border rounded">
            </label>

            <div class="grid grid-cols-2 gap-4">
                <label class="block">
                    <span class="text-gray-700 font-medium">City</span>
                    <input type="text" name="city" required class="w-full p-2 border rounded">
                </label>

                <label class="block">
                    <span class="text-gray-700 font-medium">State</span>
                    <input type="text" name="state" required class="w-full p-2 border rounded">
                </label>
            </div>

            <label class="block">
                <span class="text-gray-700 font-medium">Property Type</span>
                <input type="text" name="type" required class="w-full p-2 border rounded" placeholder="e.g. Apartment, Duplex, Land">
            </label>

            <div class="grid grid-cols-3 gap-4">
                <label class="block">
                    <span class="text-gray-700 font-medium">Bedrooms</span>
                    <input type="number" name="bedrooms" class="w-full p-2 border rounded">
                </label>

                <label class="block">
                    <span class="text-gray-700 font-medium">Bathrooms</span>
                    <input type="number" name="bathrooms" class="w-full p-2 border rounded">
                </label>

                <label class="block">
                    <span class="text-gray-700 font-medium">Size (sq ft)</span>
                    <input type="number" name="size" class="w-full p-2 border rounded">
                </label>
            </div>

            <label class="block">
                <span class="text-gray-700 font-medium">Status</span>
                <select name="status" class="w-full p-2 border rounded">
                    <option value="for sale">For Sale</option>
                    <option value="sold">Sold</option>
                    <option value="pending">Pending</option>
                </select>
            </label>

            <!-- ✅ Correct single featured image upload -->
            <label class="block">
                <span class="text-gray-700 font-medium">Featured Image</span>
                <input type="file" name="featured_image" accept="image/*" class="w-full mt-1 p-2 border rounded">
                <small class="text-gray-500">Upload the main image for this property.</small>
            </label>

            <input type="submit" value="Save Property" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded cursor-pointer">
        </form>

        <div class="mt-6 flex justify-between items-center">
            <a href="dashboard.php" class="text-blue-600 hover:underline text-sm">← Back to Dashboard</a>
            <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm">
                Logout
            </a>
        </div>
    </div>
</body>
</html>
