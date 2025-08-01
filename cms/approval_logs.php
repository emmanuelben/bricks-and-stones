<?php
require_once 'auth.php';
require_once 'includes/db.php';

$stmt = $pdo->query("
    SELECT al.*, p.title 
    FROM approval_logs al 
    JOIN properties p ON al.property_id = p.id 
    ORDER BY al.approved_at DESC
");
$logs = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Approval Logs</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-6 text-gray-900">

<h1 class="text-2xl font-bold mb-4">📜 Approval Logs</h1>

<div class="bg-white shadow rounded overflow-x-auto">
    <table class="min-w-full text-sm">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-4 py-2">Property</th>
                <th class="px-4 py-2">Admin</th>
                <th class="px-4 py-2">Approved At</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($logs as $log): ?>
                <tr class="border-t">
                    <td class="px-4 py-2"><?= htmlspecialchars($log['title']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($log['admin_username']) ?></td>
                    <td class="px-4 py-2"><?= htmlspecialchars($log['approved_at']) ?></td>
                </tr>
            <?php endforeach; ?>
            <?php if (empty($logs)): ?>
                <tr><td colspan="3" class="px-4 py-2 text-center text-gray-500">No approvals yet.</td></tr>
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
