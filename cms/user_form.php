<?php
require_once 'includes/db.php';
require_once 'auth.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}


$id = $_GET['id'] ?? null;
$editing = false;
$user = ['name' => '', 'email' => '', 'role' => 'user'];

if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE id = ?");
    $stmt->execute([$id]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($user) $editing = true;
}

$pageTitle = $editing ? 'Edit User' : 'Add User';
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('mobileSidebar').classList.toggle('hidden');
        }
        function toggleDark() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        }
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">

<div class="flex min-h-screen">

    <!-- Sidebar -->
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
    <main class="flex-1 ml-0 md:ml-64 p-4 md:p-6">
        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between mb-4">
            <button onclick="toggleSidebar()" class="text-2xl">☰</button>
            <h1 class="text-xl font-bold"><?= htmlspecialchars($pageTitle) ?></h1>
        </div>

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl md:text-3xl font-bold">👤 <?= $editing ? 'Edit' : 'Add' ?> User</h1>
        </div>

        <!-- Flash Message -->
        <?php if (isset($_SESSION['flash'])): ?>
            <div id="flashMessage" class="mb-4 px-4 py-2 rounded border shadow
                <?= $_SESSION['flash']['type'] === 'success' ? 'bg-green-100 text-green-800 border-green-300' :
                     ($_SESSION['flash']['type'] === 'warning' ? 'bg-yellow-100 text-yellow-800 border-yellow-300' : 'bg-red-100 text-red-700 border-red-300') ?>">
                <?= htmlspecialchars($_SESSION['flash']['message']) ?>
                <button onclick="this.parentElement.remove()" class="ml-2 float-right font-bold">×</button>
            </div>
            <script>
                setTimeout(() => {
                    const msg = document.getElementById('flashMessage');
                    if (msg) msg.style.display = 'none';
                }, 4000);
            </script>
            <?php unset($_SESSION['flash']); ?>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded border border-red-300">
                <?= htmlspecialchars($_GET['error']) ?>
            </div>
        <?php endif; ?>

        <!-- User Form -->
        <form action="save_user.php" method="post" class="space-y-6 max-w-2xl w-full bg-white dark:bg-gray-800 p-6 rounded shadow">
            <?php if ($editing): ?>
                <input type="hidden" name="id" value="<?= htmlspecialchars($user['id']) ?>">
            <?php endif; ?>

            <div class="flex flex-col gap-2">
                <label for="name" class="font-medium">Full Name</label>
                <input type="text" id="name" name="name" required value="<?= htmlspecialchars($user['name']) ?>"
                       class="px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700">
            </div>

            <div class="flex flex-col gap-2">
                <label for="email" class="font-medium">Email</label>
                <input type="email" id="email" name="email" required value="<?= htmlspecialchars($user['email']) ?>"
                       class="px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700">
            </div>

            <?php if (!$editing): ?>
                <div class="flex flex-col gap-2">
                    <label for="password" class="font-medium">Password</label>
                    <input type="password" id="password" name="password" required
                           class="px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700">
                </div>
            <?php endif; ?>

            <div class="flex flex-col gap-2">
                <label for="role" class="block text-sm font-medium mb-1">Role</label>
                <select name="role" id="role"
                        class="w-full px-4 py-2 border rounded dark:bg-gray-700 dark:text-white dark:border-gray-600">
                    <option value="user" <?= ($user['role'] ?? '') === 'user' ? 'selected' : '' ?>>User</option>
                    <option value="admin" <?= ($user['role'] ?? '') === 'admin' ? 'selected' : '' ?>>Admin</option>
                </select>
            </div>

            <div class="text-right">
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                    <?= $editing ? 'Update' : 'Create' ?> User
                </button>
            </div>
        </form>
    </main>
</div>

</body>
</html>
