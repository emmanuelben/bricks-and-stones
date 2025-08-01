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
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Activity Logs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="hidden md:flex md:flex-col w-64 bg-white dark:bg-gray-800 p-6 shadow-md fixed h-full">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 ml-0 md:ml-64 p-6">
        <h1 class="text-2xl font-bold mb-6">📜 Activity Logs</h1>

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

        <div class="bg-white dark:bg-gray-800 rounded shadow overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-200 dark:bg-gray-700 text-left">
                    <tr>
                        <th class="p-3">User</th>
                        <th class="p-3">Action</th>
                        <th class="p-3">Description</th>
                        <th class="p-3">Timestamp</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (count($logs) > 0): ?>
                        <?php foreach ($logs as $log): ?>
                            <tr class="border-b border-gray-200 dark:border-gray-700">
                                <td class="p-3"><?= htmlspecialchars($log['user_name']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($log['action']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($log['description']) ?></td>
                                <td class="p-3"><?= htmlspecialchars($log['created_at']) ?></td>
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
    </main>
</div>

</body>
</html>
