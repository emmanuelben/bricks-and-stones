<?php
require_once 'includes/db.php';
require_once 'auth.php';

$agents = $pdo->query("SELECT * FROM agents ORDER BY created_at DESC")->fetchAll();
$currentPage = 'agents.php';
$pageTitle = "Manage Agents";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script>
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
            
            const themeIcon = document.getElementById('themeIcon');
            const themeText = document.getElementById('themeText');
            if (themeIcon && themeText) {
                themeIcon.textContent = isDark ? '☀️' : '🌙';
                themeText.textContent = isDark ? 'Light Mode' : 'Dark Mode';
            }
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 font-sans">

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
            <h1 class="text-xl font-bold"><?= htmlspecialchars($pageTitle) ?></h1>
        </div>

        <!-- Page Title & Add Button -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl md:text-3xl font-bold">👤 <?= htmlspecialchars($pageTitle) ?></h1>
            <a href="add_agent.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                + Add Agent
            </a>
        </div>

        <!-- Desktop Table View -->
        <div class="hidden md:block overflow-x-auto bg-white dark:bg-gray-800 rounded shadow-md">
            <table class="min-w-full table-auto border-collapse text-sm">
                <thead class="bg-gray-200 dark:bg-gray-700 text-left uppercase text-gray-700 dark:text-gray-200">
                    <tr>
                        <th class="p-4">Photo</th>
                        <th class="p-4">Name</th>
                        <th class="p-4">Email</th>
                        <th class="p-4">Phone</th>
                        <th class="p-4">Created</th>
                        <th class="p-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($agents as $agent): ?>
                        <tr class="border-t dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="p-4">
                                <?php if (!empty($agent['photo'])): ?>
                                    <img src="uploads/agents/<?= htmlspecialchars($agent['photo']) ?>" alt="Agent Photo" class="w-12 h-12 rounded-full object-cover">
                                <?php else: ?>
                                    <div class="w-12 h-12 bg-gray-300 dark:bg-gray-700 rounded-full flex items-center justify-center text-gray-600 dark:text-gray-300 text-xs">N/A</div>
                                <?php endif; ?>
                            </td>
                            <td class="p-4 font-medium"><?= htmlspecialchars($agent['name']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($agent['email']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($agent['phone']) ?></td>
                            <td class="p-4"><?= date('Y-m-d', strtotime($agent['created_at'])) ?></td>
                            <td class="p-4 space-x-2">
                                <a href="edit_agent.php?id=<?= $agent['id'] ?>" class="text-blue-500 hover:underline">Edit</a>
                                <a href="delete_agent.php?id=<?= $agent['id'] ?>" class="text-red-500 hover:underline" onclick="return confirm('Delete this agent?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (count($agents) === 0): ?>
                        <tr>
                            <td colspan="6" class="p-6 text-center text-gray-500 dark:text-gray-400">No agents found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden space-y-4">
            <?php foreach ($agents as $agent): ?>
                <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
                    <div class="flex items-center gap-4 mb-2">
                        <?php if (!empty($agent['photo'])): ?>
                            <img src="uploads/agents/<?= htmlspecialchars($agent['photo']) ?>" alt="Agent Photo" class="w-12 h-12 rounded-full object-cover">
                        <?php else: ?>
                            <div class="w-12 h-12 bg-gray-300 dark:bg-gray-700 rounded-full flex items-center justify-center text-gray-600 dark:text-gray-300 text-xs">N/A</div>
                        <?php endif; ?>
                        <div>
                            <div class="font-semibold"><?= htmlspecialchars($agent['name']) ?></div>
                            <div class="text-sm text-gray-600 dark:text-gray-400"><?= htmlspecialchars($agent['email']) ?></div>
                            <div class="text-sm text-gray-600 dark:text-gray-400"><?= htmlspecialchars($agent['phone']) ?></div>
                        </div>
                    </div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                        Created: <?= date('Y-m-d', strtotime($agent['created_at'])) ?>
                    </div>
                    <div class="space-x-4">
                        <a href="edit_agent.php?id=<?= $agent['id'] ?>" class="text-blue-600 hover:underline">Edit</a>
                        <a href="delete_agent.php?id=<?= $agent['id'] ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete this agent?');">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (count($agents) === 0): ?>
                <div class="p-4 text-center text-gray-500 dark:text-gray-400">No agents found.</div>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>  