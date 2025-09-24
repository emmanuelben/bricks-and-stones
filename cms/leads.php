<?php
require_once 'includes/db.php';
require_once 'auth.php';
$currentPage = 'leads.php';

$leads = $pdo->query("
    SELECT leads.*, properties.title AS property_title
    FROM leads 
    LEFT JOIN properties ON leads.property_id = properties.id
    ORDER BY leads.created_at DESC
")->fetchAll();

$pageTitle = "Lead Management";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?></title>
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
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">

<div class="flex min-h-screen">

    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex md:flex-col w-64 bg-white dark:bg-gray-800 p-6 shadow-md fixed h-full z-50">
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
            <h1 class="text-xl font-bold"><?= $pageTitle ?></h1>
        </div>

        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl md:text-3xl font-bold">📨 Leads</h1>
            <a href="add_lead.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                + Add Lead
            </a>
        </div>

        <!-- Alerts -->
        <?php if (isset($_GET['deleted'])): ?>
            <div class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded border border-green-300">
                Lead deleted successfully.
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded border border-red-300">
                Could not delete lead.
            </div>
        <?php endif; ?>

        <!-- Desktop Table -->
        <div class="hidden md:block overflow-x-auto bg-white dark:bg-gray-800 rounded shadow-md">
            <table class="min-w-full table-auto border-collapse text-sm">
                <thead class="bg-gray-200 dark:bg-gray-700 text-left">
                    <tr>
                        <th class="p-4 font-medium">Name</th>
                        <th class="p-4 font-medium">Phone</th>
                        <th class="p-4 font-medium">Email</th>
                        <th class="p-4 font-medium">Property</th>
                        <th class="p-4 font-medium">Message</th>
                        <th class="p-4 font-medium">Status</th>
                        <th class="p-4 font-medium">Submitted</th>
                        <th class="p-4 font-medium">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($leads as $lead): ?>
                        <tr class="border-t border-gray-300 dark:border-gray-600 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="p-4"><?= htmlspecialchars($lead['name']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($lead['phone']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($lead['email']) ?></td>
                            <td class="p-4"><?= htmlspecialchars($lead['property_title'] ?? '—') ?></td>
                            <td class="p-4 max-w-xs truncate" title="<?= htmlspecialchars($lead['message']) ?>">
                                <?= htmlspecialchars(mb_strimwidth($lead['message'], 0, 50, '…')) ?>
                            </td>
                            <td class="p-4">
                                <span class="px-2 py-1 rounded text-xs font-semibold 
                                    <?= $lead['status'] === 'new' ? 'bg-yellow-100 text-yellow-800' :
                                         ($lead['status'] === 'contacted' ? 'bg-blue-100 text-blue-800' :
                                         'bg-green-100 text-green-800') ?>">
                                    <?= ucfirst($lead['status']) ?>
                                </span>
                            </td>
                            <td class="p-4"><?= date('Y-m-d', strtotime($lead['created_at'])) ?></td>
                            <td class="p-4 space-x-2">
                                <a href="edit_lead.php?id=<?= $lead['id'] ?>" class="text-blue-600 dark:text-blue-400 hover:underline">Edit</a>
                                |
                                <a href="delete_lead.php?id=<?= $lead['id'] ?>" class="text-red-600 dark:text-red-400 hover:underline" onclick="return confirm('Delete this lead?');">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>

                    <?php if (count($leads) === 0): ?>
                        <tr>
                            <td colspan="8" class="p-6 text-center text-gray-500 dark:text-gray-400">No leads found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden space-y-4">
            <?php foreach ($leads as $lead): ?>
                <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
                    <div class="mb-2">
                        <div class="font-semibold text-lg"><?= htmlspecialchars($lead['name']) ?></div>
                        <div class="text-sm text-gray-600 dark:text-gray-400"><?= htmlspecialchars($lead['phone']) ?></div>
                        <div class="text-sm text-gray-600 dark:text-gray-400"><?= htmlspecialchars($lead['email']) ?></div>
                        <div class="text-sm italic text-blue-700 dark:text-blue-300">
                            <?= htmlspecialchars($lead['property_title'] ?? '—') ?>
                        </div>
                    </div>
                    <div class="mb-2 text-sm text-gray-700 dark:text-gray-300">
                        <?= nl2br(htmlspecialchars($lead['message'])) ?>
                    </div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-1">
                        Status: <strong><?= ucfirst($lead['status']) ?></strong>
                    </div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                        Submitted: <?= date('Y-m-d', strtotime($lead['created_at'])) ?>
                    </div>
                    <div class="flex space-x-4 text-sm">
                        <a href="edit_lead.php?id=<?= $lead['id'] ?>" class="text-blue-600 dark:text-blue-400 hover:underline">Edit</a>
                        <a href="delete_lead.php?id=<?= $lead['id'] ?>" class="text-red-600 dark:text-red-400 hover:underline" onclick="return confirm('Delete this lead?');">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>

            <?php if (count($leads) === 0): ?>
                <div class="p-4 text-center text-gray-500 dark:text-gray-400">No leads found.</div>
            <?php endif; ?>
        </div>

    </main>
</div>

</body>
</html>
