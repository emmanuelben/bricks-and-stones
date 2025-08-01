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
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        <aside id="mobileSidebar" class="fixed left-0 top-0 w-64 bg-white dark:bg-gray-800 h-full p-6 shadow-md transform transition-transform duration-300 -translate-x-full z-50">
            <button onclick="toggleSidebar()" class="mb-4 text-red-500 font-bold text-lg">× Close</button>
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col ml-0 md:ml-64 p-4 md:p-6">

        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between mb-4">
            <button onclick="toggleSidebar()" class="text-2xl">☰</button>
            <h1 class="text-xl font-bold">Dashboard</h1>
        </div>

        <!-- Header Controls -->
        <div class="flex justify-between items-center mb-4">
            <h1 class="text-2xl md:text-3xl font-bold">📊 Dashboard</h1>
            <div class="hidden md:flex space-x-2">
                <a href="add_property.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">+ Add Property</a>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">Logout</a>
            </div>
        </div>

        <!-- Dashboard Analytics -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                <h2 class="text-lg font-semibold mb-2">Properties by Status</h2>
                <canvas id="statusChart" height="200"></canvas>
            </div>
            <div class="bg-white dark:bg-gray-800 p-4 rounded shadow">
                <h2 class="text-lg font-semibold mb-2">Properties by Type</h2>
                <canvas id="typeChart" height="200"></canvas>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" class="grid grid-cols-1 md:grid-cols-5 gap-4 bg-white dark:bg-gray-800 p-4 rounded shadow mb-6">
            <input type="text" name="search" placeholder="Search by Title/City"
                   class="p-2 border rounded col-span-1 md:col-span-2 text-black dark:text-white bg-white dark:bg-gray-700"
                   value="<?= htmlspecialchars($search) ?>">

            <select name="status" class="p-2 border rounded bg-white dark:bg-gray-700 text-black dark:text-white">
                <option value="">All Status</option>
                <option value="for sale" <?= $status === 'for sale' ? 'selected' : '' ?>>For Sale</option>
                <option value="sold" <?= $status === 'sold' ? 'selected' : '' ?>>Sold</option>
                <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
            </select>

            <select name="type" class="p-2 border rounded bg-white dark:bg-gray-700 text-black dark:text-white">
                <option value="">All Types</option>
                <option value="apartment" <?= $type === 'apartment' ? 'selected' : '' ?>>Apartment</option>
                <option value="duplex" <?= $type === 'duplex' ? 'selected' : '' ?>>Duplex</option>
                <option value="bungalow" <?= $type === 'bungalow' ? 'selected' : '' ?>>Bungalow</option>
            </select>

            <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">Filter</button>
        </form>

        <!-- Properties Table -->
        <div class="bg-white dark:bg-gray-800 shadow-md rounded overflow-x-auto">
            <table class="min-w-full text-sm text-left">
                <thead class="bg-gray-200 dark:bg-gray-700">
                    <tr>
                        <th class="px-4 py-2">Title</th>
                        <th class="px-4 py-2">City</th>
                        <th class="px-4 py-2">Price</th>
                        <th class="px-4 py-2">Status</th>
                        <th class="px-4 py-2">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($properties as $property): ?>
                        <tr class="border-t border-gray-300 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="px-4 py-2 font-medium"><?= htmlspecialchars($property['title']) ?></td>
                            <td class="px-4 py-2"><?= htmlspecialchars($property['city']) ?></td>
                            <td class="px-4 py-2 font-semibold text-green-700 dark:text-green-400">₦<?= number_format($property['price']) ?></td>
                            <td class="px-4 py-2 capitalize"><?= htmlspecialchars($property['status']) ?></td>
                            <td class="px-4 py-2 space-x-2">
                                <a href="edit_property.php?id=<?= $property['id'] ?>" class="text-blue-600 hover:underline">Edit</a>
                                <a href="delete_property.php?id=<?= $property['id'] ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:underline">Delete</a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($properties)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-4 text-gray-600 dark:text-gray-300">No properties found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <?php if ($totalPages > 1): ?>
                <div class="flex justify-center mt-4 space-x-2">
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
                           class="px-3 py-1 rounded border <?= $i == $page ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-800 dark:text-white' ?>">
                            <?= $i ?>
                        </a>
                    <?php endfor; ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<!-- Sidebar Toggle Script -->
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

    if (localStorage.getItem('theme') === 'dark') {
        document.documentElement.classList.add('dark');
    }

    // Chart.js rendering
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
            responsive: true
        }
    });
</script>

</body>
</html>  