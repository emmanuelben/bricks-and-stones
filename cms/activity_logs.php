<?php
// Start session only if it's not already active
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/db.php';
require_once 'auth.php';
require_once 'includes/helpers.php';

// Only admin can view logs
if ($_SESSION['user_role'] !== 'admin') {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Unauthorized access.'
    ];
    header('Location: index.php');
    exit;
}

// Fetch logs with user information
$stmt = $pdo->query("
    SELECT logs.*, users.name AS user_name 
    FROM logs 
    JOIN users ON logs.user_id = users.id 
    ORDER BY logs.created_at DESC
");
$logs = $stmt->fetchAll(PDO::FETCH_ASSOC);

$currentPage = 'activity_logs.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Activity Logs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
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
    <style>
        @media (max-width: 768px) {
            .mobile-table-cell {
                display: block;
                width: 100%;
                padding: 0.5rem;
                border-bottom: 1px solid #e5e7eb;
            }
            .mobile-table-cell::before {
                content: attr(data-label);
                font-weight: 600;
                display: inline-block;
                width: 120px;
                color: #6b7280;
            }
            .mobile-table-row {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #e5e7eb;
                border-radius: 0.5rem;
            }
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">

<div class="flex min-h-screen">
    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex md:flex-col w-64 bg-white dark:bg-gray-800 p-6 shadow-md fixed h-full z-30">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <!-- Mobile Sidebar Toggle -->
    <div id="mobileSidebarWrapper" class="md:hidden fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black bg-opacity-50" onclick="toggleSidebar()"></div>
        <aside id="mobileSidebar" class="fixed left-0 top-0 w-64 bg-white dark:bg-gray-800 h-full p-6 shadow-md transform transition-transform duration-300 -translate-x-full z-50 overflow-y-auto">
            <button onclick="toggleSidebar()" class="mb-4 text-red-500 font-bold text-lg">× Close</button>
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 ml-0 md:ml-64 p-4 md:p-6">
        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between mb-4 p-2 bg-white dark:bg-gray-800 rounded shadow">
            <button onclick="toggleSidebar()" class="text-xl">☰</button>
            <h1 class="text-lg font-bold">Activity Logs</h1>
        </div>

        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">📜 Activity Logs</h1>
        </div>

        <!-- Flash message -->
        <?php if (isset($_SESSION['flash'])): ?>
            <div class="mb-4 px-4 py-2 rounded border shadow 
                <?= $_SESSION['flash']['type'] === 'success' ? 'bg-green-100 text-green-800 border-green-300' :
                     ($_SESSION['flash']['type'] === 'warning' ? 'bg-yellow-100 text-yellow-800 border-yellow-300' : 'bg-red-100 text-red-700 border-red-300') ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                <button onclick="this.parentElement.remove()" class="ml-2 float-right font-bold">×</button>
            </div>
            <?php unset($_SESSION['flash']); ?>
        <?php endif; ?>

        <!-- Logs Table -->
        <div class="bg-white dark:bg-gray-800 rounded shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm md:table">
                    <thead class="bg-gray-200 dark:bg-gray-700 hidden md:table-header-group">
                        <tr>
                            <th class="p-3 text-left">User</th>
                            <th class="p-3 text-left">Action</th>
                            <th class="p-3 text-left">Description</th>
                            <th class="p-3 text-left">Timestamp</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($logs) > 0): ?>
                            <?php foreach ($logs as $log): ?>
                                <tr class="border-b border-gray-200 dark:border-gray-700 md:table-row mobile-table-row">
                                    <td class="p-3 md:table-cell mobile-table-cell" data-label="User">
                                        <?= htmlspecialchars($log['user_name']) ?>
                                    </td>
                                    <td class="p-3 md:table-cell mobile-table-cell" data-label="Action">
                                        <?= htmlspecialchars($log['action']) ?>
                                    </td>
                                    <td class="p-3 md:table-cell mobile-table-cell" data-label="Description">
                                        <?= htmlspecialchars($log['description']) ?>
                                    </td>
                                    <td class="p-3 md:table-cell mobile-table-cell" data-label="Timestamp">
                                        <?= htmlspecialchars($log['created_at']) ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="4" class="p-4 text-center text-gray-500">No logs available.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</div>

<script>
    function toggleSidebar() {
        const wrapper = document.getElementById('mobileSidebarWrapper');
        const sidebar = document.getElementById('mobileSidebar');
        const isHidden = wrapper.classList.contains('hidden');

        if (isHidden) {
            wrapper.classList.remove('hidden');
            setTimeout(() => sidebar.classList.remove('-translate-x-full'), 10);
        } else {
            sidebar.classList.add('-translate-x-full');
            setTimeout(() => wrapper.classList.add('hidden'), 300);
        }
    }

    function toggleDark() {
        document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
    }


</script>

</body>
</html>