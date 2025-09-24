<?php
require_once 'includes/db.php';
require_once 'auth.php';
require_once 'includes/helpers.php';


$currentPage = 'users.php';
$pageTitle = "User Management";

// Handle filters
$search = trim($_GET['search'] ?? '');
$roleFilter = trim($_GET['role'] ?? '');

$sql = "SELECT * FROM users WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (name LIKE :search OR email LIKE :search)";
    $params[':search'] = "%$search%";
}

if ($roleFilter !== '') {
    $sql .= " AND role = :role";
    $params[':role'] = $roleFilter;
}

$sql .= " ORDER BY created_at DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">
<div class="min-h-screen flex flex-col md:flex-row">
    
    <!-- Sidebar (Desktop) -->
    <aside class="hidden md:block w-full md:w-64 bg-white dark:bg-gray-800 p-6 shadow-md">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <!-- Sidebar (Mobile) -->
    <div id="mobileSidebar" class="fixed inset-0 z-40 hidden bg-black bg-opacity-50">
        <aside class="w-64 bg-white dark:bg-gray-800 h-full p-6 shadow-md">
            <button onclick="toggleSidebar()" class="mb-4 text-red-500 font-bold text-lg">× Close</button>
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 p-4 md:p-6">
        <!-- Header (Mobile) -->
        <div class="md:hidden flex items-center justify-between mb-4">
            <button onclick="toggleSidebar()" class="text-2xl">☰</button>
            <h1 class="text-xl font-bold"><?= htmlspecialchars($pageTitle) ?></h1>
        </div>

        <!-- Page Title & Add Button -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-6 gap-2">
            <h1 class="text-2xl md:text-3xl font-bold">👥 User Management</h1>
            <a href="user_form.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow text-sm sm:text-base w-full sm:w-auto text-center">
                + Add User
            </a>
        </div>

        <!-- Flash Messages -->
        <?php if (isset($_SESSION['flash'])): ?>
            <?php
                $type = $_SESSION['flash']['type'] ?? 'info';
                $message = $_SESSION['flash']['message'] ?? '';
                unset($_SESSION['flash']);
                $color = match($type) {
                    'success' => 'green',
                    'warning' => 'yellow',
                    'danger'  => 'red',
                    default   => 'gray'
                };
            ?>
            <div id="flashMessage" class="mb-4 px-4 py-2 rounded border shadow bg-<?= $color ?>-100 text-<?= $color ?>-800 border-<?= $color ?>-300 relative">
                <?= htmlspecialchars($message) ?>
                <button onclick="this.parentElement.remove()" class="absolute top-1 right-2 text-xl font-bold">&times;</button>
            </div>
            <script>
                setTimeout(() => {
                    const msg = document.getElementById('flashMessage');
                    if (msg) msg.style.display = 'none';
                }, 4000);
            </script>
        <?php endif; ?>

        <!-- Search / Filter Form -->
        <form method="GET" class="mb-6 flex flex-col sm:flex-row flex-wrap gap-2 items-start sm:items-center">
            <input
                type="text"
                name="search"
                value="<?= htmlspecialchars($search) ?>"
                placeholder="Search by name or email"
                class="px-4 py-2 border rounded w-full sm:w-64 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
            >
            <select
                name="role"
                class="px-4 py-2 border rounded w-full sm:w-48 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
            >
                <option value="">All Roles</option>
                <option value="admin" <?= $roleFilter === 'admin' ? 'selected' : '' ?>>Admin</option>
                <option value="user" <?= $roleFilter === 'user' ? 'selected' : '' ?>>User</option>
            </select>
            <button
                type="submit"
                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded shadow w-full sm:w-auto"
            >
                Filter
            </button>
            <?php if ($search || $roleFilter): ?>
                <a href="users.php" class="ml-2 text-sm text-gray-500 underline">Clear</a>
            <?php endif; ?>
        </form>
        <?php if ($_SESSION['user_role'] === 'admin'): ?>
         <div class="mb-4">
           <a
            href="export_users.php?search=<?= urlencode($search) ?>&role=<?= urlencode($roleFilter) ?>"
            class="inline-block bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded shadow text-sm"
            >
              📁 Export to Excel
           </a>
         </div>
        <?php endif; ?>


        <!-- User Table -->
        <div class="overflow-x-auto bg-white dark:bg-gray-800 rounded shadow">
            <table class="min-w-full table-auto text-sm">
                <thead>
                    <tr class="bg-gray-100 dark:bg-gray-700 text-left font-semibold">
                        <th class="px-4 py-3">#</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Role</th>
                        <th class="px-4 py-3">Joined</th>
                        <th class="px-4 py-3">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($users)): ?>
                        <tr>
                            <td colspan="6" class="px-4 py-4 text-center text-gray-500">No users found.</td>
                        </tr>
                    <?php else: ?>
                        <?php foreach ($users as $i => $user): ?>
                            <tr class="border-t dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                                <td class="px-4 py-3"><?= $i + 1 ?></td>
                                <td class="px-4 py-3"><?= htmlspecialchars($user['name']) ?></td>
                                <td class="px-4 py-3"><?= htmlspecialchars($user['email']) ?></td>
                                <td class="px-4 py-3 capitalize"><?= htmlspecialchars($user['role']) ?></td>
                                <td class="px-4 py-3 text-gray-500"><?= date('M d, Y', strtotime($user['created_at'])) ?></td>
                                <td class="px-4 py-3 space-x-2">
                                    <a href="user_form.php?id=<?= $user['id'] ?>" class="text-blue-600 hover:underline">Edit</a>
                                    <?php if ($_SESSION['user_role'] === 'admin'): ?>
                                        <a href="delete_user.php?id=<?= $user['id'] ?>"
                                           class="text-red-600 hover:underline"
                                           onclick="return confirm('Are you sure you want to delete this user?')">
                                            Delete
                                        </a>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </main>
</div>
</body>
</html> 