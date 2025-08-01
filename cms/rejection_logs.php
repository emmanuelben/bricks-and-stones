<?php
require_once 'auth.php';
require_once 'includes/db.php';

$stmt = $pdo->query("
    SELECT rl.*, p.title 
    FROM rejection_logs rl
    LEFT JOIN properties p ON rl.property_id = p.id
    ORDER BY rl.rejected_at DESC
");
$logs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Rejection Logs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 text-gray-900">
    <h1 class="text-2xl font-bold mb-4">❌ Rejection Logs</h1>

    <div class="bg-white shadow rounded overflow-x-auto">
        <table class="min-w-full text-sm">
            <thead class="bg-gray-200">
                <tr>
                    <th class="px-4 py-2">Property Title</th>
                    <th class="px-4 py-2">Admin</th>
                    <th class="px-4 py-2">Rejected At</th>
                    <th class="px-4 py-2">Reason</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($logs as $log): ?>
                    <tr class="border-t">
                        <td class="px-4 py-2"><?= htmlspecialchars($log['title'] ?? 'Deleted') ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($log['admin_username']) ?></td>
                        <td class="px-4 py-2"><?= htmlspecialchars($log['rejected_at']) ?></td>
                        <td class="px-4 py-2"><?= nl2br(htmlspecialchars($log['reason'] ?? 'No reason')) ?></td>
                    </tr>
                <?php endforeach; ?>
                <?php if (empty($logs)): ?>
                    <tr><td colspan="4" class="text-center px-4 py-2 text-gray-500">No rejections logged.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    <br>
    <div class="mb-6">
      <a href="dashboard.php" class="inline-block px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700 transition">
         ← Back to Dashboard
      </a>
   </div>

</body>
</html>
