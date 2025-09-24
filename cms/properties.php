<?php
require_once 'includes/db.php';
require_once 'auth.php';
require_once 'includes/helpers.php';


$currentPage = 'properties.php';
$properties = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC")->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Properties</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script>
        // Initialize theme immediately to prevent flash
        const isDarkMode = localStorage.getItem('theme') !== 'light';
        if (isDarkMode) {
            document.documentElement.classList.add('dark');
        }
        
        function toggleSidebar() {
            document.getElementById('mobileSidebar').classList.toggle('hidden');
        }
        function toggleDark() {
            document.documentElement.classList.toggle('dark');
            const isDark = document.documentElement.classList.contains('dark');
            localStorage.setItem('theme', isDark ? 'dark' : 'light');
            
            // Update button text and icon
            const themeIcon = document.getElementById('themeIcon');
            const themeText = document.getElementById('themeText');
            if (themeIcon && themeText) {
                themeIcon.textContent = isDark ? '☀️' : '🌙';
                themeText.textContent = isDark ? 'Light Mode' : 'Dark Mode';
            }
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 font-sans">

<div class="flex min-h-screen">

    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex md:flex-col w-64 bg-white dark:bg-gray-800 p-6 shadow-md fixed h-full">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <!-- Mobile Sidebar -->
    <div id="mobileSidebar" class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden">
        <aside class="w-64 bg-white dark:bg-gray-800 h-full p-6 shadow-md">
            <button onclick="toggleSidebar()" class="mb-4 text-red-500 font-bold text-lg">× Close</button>
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col ml-0 md:ml-64 p-4 md:p-6">

        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between mb-4">
            <button onclick="toggleSidebar()" class="text-2xl">☰</button>
            <h1 class="text-xl font-bold">Properties</h1>
        </div>

        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl md:text-3xl font-bold">🏢 All Properties</h1>
            <a href="add_property.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                + Add Property
            </a>
        </div>

        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto bg-white dark:bg-gray-800 rounded shadow-md">
            <table class="min-w-full table-auto border-collapse text-sm">
                <thead class="bg-gray-200 dark:bg-gray-700 text-left uppercase text-xs text-gray-600 dark:text-gray-300">
                    <tr>
                        <th class="p-4">ID</th>
                        <th class="p-4">Title</th>
                        <th class="p-4">Price</th>
                        <th class="p-4">City</th>
                        <th class="p-4">Status</th>
                        <th class="p-4">Created</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($properties as $prop): ?>
                        <tr class="border-t hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="p-4"><?= htmlspecialchars($prop['id']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($prop['title']) ?></td>
                            <td class="p-4 text-green-700 dark:text-green-400 font-semibold">₦<?= number_format($prop['price']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($prop['city']) ?></td>
                            <td class="p-4">
                                <span class="inline-block px-2 py-1 text-xs rounded bg-gray-100 dark:bg-gray-600 text-gray-800 dark:text-white">
                                    <?= htmlspecialchars($prop['status']) ?>
                                </span>
                            </td>
                            <td class="p-4"><?= date('Y-m-d', strtotime($prop['created_at'])) ?></td>
                            <td class="p-4 space-x-2">
                                <a href="edit_property.php?id=<?= $prop['id'] ?>" class="text-blue-600 dark:text-blue-400 hover:underline">Edit</a>
                                <a href="delete_property.php?id=<?= $prop['id'] ?>" class="text-red-600 dark:text-red-400 hover:underline" onclick="return confirm('Delete this property?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($properties) === 0): ?>
                        <tr>
                            <td colspan="7" class="p-6 text-center text-gray-500 dark:text-gray-400">No properties found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden space-y-4">
            <?php foreach ($properties as $prop): ?>
                <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
                    <div class="font-bold text-lg mb-1"><?= htmlspecialchars($prop['title']) ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                        <span class="font-medium">City:</span> <?= htmlspecialchars($prop['city']) ?>
                    </div>
                    <div class="text-sm text-green-700 dark:text-green-400 font-semibold mb-1">
                        ₦<?= number_format($prop['price']) ?>
                    </div>
                    <div class="text-sm mb-1">
                        <span class="font-medium">Status:</span> <?= htmlspecialchars($prop['status']) ?>
                    </div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                        Added: <?= date('Y-m-d', strtotime($prop['created_at'])) ?>
                    </div>
                    <div class="space-x-4">
                        <a href="edit_property.php?id=<?= $prop['id'] ?>" class="text-blue-600 dark:text-blue-400 hover:underline text-sm">Edit</a>
                        <a href="delete_property.php?id=<?= $prop['id'] ?>" class="text-red-600 dark:text-red-400 hover:underline text-sm"
                           onclick="return confirm('Delete this property?');">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (count($properties) === 0): ?>
                <div class="p-4 text-center text-gray-500 dark:text-gray-400">No properties found.</div>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>
