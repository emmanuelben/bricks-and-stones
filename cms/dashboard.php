<?php
require_once 'auth.php';
require_once 'includes/db.php';
$currentPage = 'dashboard.php';

$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';
$type = $_GET['type'] ?? '';
$itemsPerPage = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $itemsPerPage;

$query = "SELECT * FROM properties WHERE 1";
$params = [];

if ($search) {
    $query .= " AND (title LIKE ? OR city LIKE ?)";
    $params[] = "%$search%";
    $params[] = "%$search%";
}
if ($status) {
    $query .= " AND status = ?";
    $params[] = $status;
}
if ($type) {
    $query .= " AND type = ?";
    $params[] = $type;
}

$countQuery = str_replace("SELECT *", "SELECT COUNT(*)", $query);
$countStmt = $pdo->prepare($countQuery);
$countStmt->execute($params);
$totalItems = $countStmt->fetchColumn();
$totalPages = ceil($totalItems / $itemsPerPage);

$query .= " ORDER BY created_at DESC LIMIT $itemsPerPage OFFSET $offset";
$stmt = $pdo->prepare($query);
$stmt->execute($params);
$properties = $stmt->fetchAll();

// Dashboard analytics
$statusCounts = $pdo->query("SELECT status, COUNT(*) as count FROM properties GROUP BY status")->fetchAll(PDO::FETCH_KEY_PAIR);
$typeCounts = $pdo->query("SELECT type, COUNT(*) as count FROM properties GROUP BY type")->fetchAll(PDO::FETCH_KEY_PAIR);
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        @media (max-width: 640px) {
            .mobile-vertical { flex-direction: column; }
            .mobile-full { width: 100% !important; }
            .mobile-text-sm { font-size: 0.875rem; }
            .mobile-chart { height: 160px !important; }
            .mobile-compact { padding: 0.25rem; margin: 0.25rem; }
            .mobile-hide-status { display: none; }
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">

<div class="flex min-h-screen">
    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex md:flex-col w-64 bg-white dark:bg-gray-800 p-6 shadow-md fixed h-full z-30">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <!-- Mobile Sidebar -->
    <div id="mobileSidebarWrapper" class="md:hidden fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black bg-opacity-50" onclick="toggleSidebar()"></div>
        <aside id="mobileSidebar" class="fixed left-0 top-0 w-64 bg-white dark:bg-gray-800 h-full p-6 shadow-md transform transition-transform duration-300 -translate-x-full z-50 overflow-y-auto">
            <button onclick="toggleSidebar()" class="mb-4 text-red-500 font-bold text-lg">× Close</button>
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col ml-0 md:ml-64 p-2">

        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between p-2 bg-white dark:bg-gray-800 rounded mb-2">
            <button onclick="toggleSidebar()" class="text-xl">☰</button>
            <h1 class="text-lg font-bold">Dashboard</h1>
            <a href="logout.php" class="text-red-500 text-sm">Logout</a>
        </div>

        <!-- Charts Section -->
        <div class="flex flex-col gap-3 mb-3">
            <!-- Status Chart -->
            <div class="bg-white dark:bg-gray-800 rounded p-3 shadow">
                <h2 class="font-semibold mb-1 text-sm md:text-base">Properties by Status</h2>
                <div class="mobile-chart" style="height: 200px;">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
            
            <!-- Type Chart -->
            <div class="bg-white dark:bg-gray-800 rounded p-3 shadow">
                <h2 class="font-semibold mb-1 text-sm md:text-base">Properties by Type</h2>
                <div class="mobile-chart" style="height: 200px;">
                    <canvas id="typeChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" class="bg-white dark:bg-gray-800 rounded p-3 shadow mb-3">
            <div class="space-y-2">
                <input type="text" name="search" placeholder="Search by Title/City"
                       class="w-full p-2 border rounded text-sm"
                       value="<?= htmlspecialchars($search) ?>">
                
                <select name="status" class="w-full p-2 border rounded text-sm">
                    <option value="">All Status</option>
                    <option value="for sale" <?= $status === 'for sale' ? 'selected' : '' ?>>For Sale</option>
                    <option value="sold" <?= $status === 'sold' ? 'selected' : '' ?>>Sold</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                </select>
                
                <select name="type" class="w-full p-2 border rounded text-sm">
                    <option value="">All Types</option>
                    <option value="apartment" <?= $type === 'apartment' ? 'selected' : '' ?>>Apartment</option>
                    <option value="duplex" <?= $type === 'duplex' ? 'selected' : '' ?>>Duplex</option>
                    <option value="bungalow" <?= $type === 'bungalow' ? 'selected' : '' ?>>Bungalow</option>
                </select>
                
                <button type="submit" class="w-full bg-green-600 text-white p-2 rounded text-sm">
                    Filter
                </button>
            </div>
        </form>

        <!-- Properties Table -->
        <div class="bg-white dark:bg-gray-800 rounded shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-xs md:text-sm">
                    <thead class="bg-gray-200 dark:bg-gray-700">
                        <tr>
                            <th class="p-2 text-left">Title</th>
                            <th class="p-2 text-left">Price</th>
                            <th class="p-2 text-left mobile-hide-status">Status</th>
                            <th class="p-2 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($properties as $property): ?>
                        <tr class="border-t border-gray-200 dark:border-gray-700">
                            <td class="p-2">
                                <div class="font-medium"><?= htmlspecialchars($property['title']) ?></div>
                                <div class="text-gray-500 text-xs"><?= htmlspecialchars($property['city']) ?></div>
                            </td>
                            <td class="p-2 font-semibold text-green-700 dark:text-green-400">
                                ₦<?= number_format($property['price']) ?>
                            </td>
                            <td class="p-2 capitalize mobile-hide-status">
                                <?= htmlspecialchars($property['status']) ?>
                            </td>
                            <td class="p-2 space-x-1">
                                <a href="edit_property.php?id=<?= $property['id'] ?>" class="text-blue-500 text-xs">Edit</a>
                                <a href="delete_property.php?id=<?= $property['id'] ?>" 
                                   onclick="return confirm('Are you sure?')" 
                                   class="text-red-500 text-xs">Del</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            
            <!-- Pagination -->
            <?php if ($totalPages > 1): ?>
            <div class="flex justify-center p-2 space-x-1">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
                   class="px-2 py-1 rounded text-xs <?= $i == $page ? 'bg-blue-500 text-white' : 'bg-gray-100 dark:bg-gray-700' ?>">
                    <?= $i ?>
                </a>
                <?php endfor; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>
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

    // Initialize charts
    const statusData = <?= json_encode($statusCounts) ?>;
    const typeData = <?= json_encode($typeCounts) ?>;

    new Chart(document.getElementById('statusChart'), {
        type: 'bar',
        data: {
            labels: Object.keys(statusData),
            datasets: [{
                label: 'Count',
                data: Object.values(statusData),
                backgroundColor: ['#3B82F6', '#10B981', '#F59E0B']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: { legend: { display: false } }
        }
    });

    new Chart(document.getElementById('typeChart'), {
        type: 'pie',
        data: {
            labels: Object.keys(typeData),
            datasets: [{
                label: 'Count',
                data: Object.values(typeData),
                backgroundColor: ['#8B5CF6', '#EC4899', '#F87171']
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false
        }
    });
</script>
</body>
</html>