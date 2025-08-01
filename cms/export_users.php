<?php
require_once 'includes/db.php';
require_once 'auth.php';

// Only admins should be able to export
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    die("Unauthorized");
}

$search = trim($_GET['search'] ?? '');
$roleFilter = trim($_GET['role'] ?? '');

$sql = "SELECT name, email, role, created_at FROM users WHERE 1=1";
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

// Set headers
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="users_export.csv"');

// Open output stream
$output = fopen('php://output', 'w');

// Write CSV headers
fputcsv($output, ['Name', 'Email', 'Role', 'Joined']);

// Write data
foreach ($users as $user) {
    fputcsv($output, [
        $user['name'],
        $user['email'],
        $user['role'],
        date('Y-m-d', strtotime($user['created_at']))
    ]);
}

fclose($output);
exit;
