<?php
require_once 'auth.php';
require_once 'includes/db.php';
$currentPage = 'dashboard.php';

// Get site logo for sidebar
require_once 'includes/settings_helper.php';

$siteLogo = get_setting($pdo, 'site_logo', '');
$siteName = get_setting($pdo, 'site_name', 'CMS');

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
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <link rel="shortcut icon" href="<?= $siteLogo ? 'uploads/settings/' . htmlspecialchars($siteLogo) : '../favicon.png' ?>" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Initialize theme immediately to prevent flash
        const isDarkMode = localStorage.getItem('theme') !== 'light';
        if (isDarkMode) {
            document.documentElement.classList.add('dark');
        }
    </script>
    <style>
        @media (max-width: 768px) {
            .mobile-vertical { flex-direction: column; }
            .mobile-full { width: 100% !important; }
            .mobile-text-sm { font-size: 0.875rem; }
            .mobile-chart { height: 200px !important; }
            .mobile-compact { padding: 0.5rem; margin: 0.25rem; }
            .mobile-hide-status { display: none; }
            .mobile-sidebar { transform: translateX(-100%); transition: transform 0.3s ease; }
            .mobile-sidebar.show { transform: translateX(0); }
            .mobile-overlay { position: fixed; inset: 0; background: rgba(0,0,0,0.5); z-index: 40; }
        }
        .chart-container { position: relative; height: 250px; }
        @media (max-width: 640px) {
            .chart-container { height: 200px; }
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
        <div class="mobile-overlay" onclick="toggleSidebar()"></div>
        <aside id="mobileSidebar" class="mobile-sidebar fixed left-0 top-0 w-64 bg-white dark:bg-gray-800 h-full p-4 shadow-lg z-50 overflow-y-auto">
            <button onclick="toggleSidebar()" class="mb-4 text-red-500 font-bold text-lg float-right">✕</button>
            <div class="clear-both"></div>
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col ml-0 md:ml-64 p-2 md:p-6">

        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between p-3 bg-white dark:bg-gray-800 rounded-lg mb-4 shadow-sm">
            <button onclick="toggleSidebar()" class="text-2xl p-2 hover:bg-gray-100 dark:hover:bg-gray-700 rounded">☰</button>
            <h1 class="text-xl font-bold">Dashboard</h1>
            <a href="logout.php" class="text-red-500 text-sm px-3 py-1 bg-red-50 dark:bg-red-900 rounded">Logout</a>
        </div>

        <!-- Desktop Header -->
        <div class="hidden md:flex items-center justify-between mb-6">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">Dashboard</h1>
            <div class="space-x-2">
                <a href="add_property.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                    + Add Property
                </a>
                <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm">
                    Logout
                </a>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 mb-6">
            <!-- Status Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
                <h2 class="font-semibold mb-3 text-base md:text-lg text-gray-800 dark:text-gray-200">Properties by Status</h2>
                <div class="chart-container">
                    <canvas id="statusChart"></canvas>
                </div>
            </div>
            
            <!-- Type Chart -->
            <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
                <h2 class="font-semibold mb-3 text-base md:text-lg text-gray-800 dark:text-gray-200">Properties by Type</h2>
                <div class="chart-container">
                    <canvas id="typeChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Filter Form -->
        <form method="GET" class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-3">
                <input type="text" name="search" placeholder="Search by Title/City"
                       class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100"
                       value="<?= htmlspecialchars($search) ?>">
                
                <select name="status" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                    <option value="">All Status</option>
                    <option value="for sale" <?= $status === 'for sale' ? 'selected' : '' ?>>For Sale</option>
                    <option value="sold" <?= $status === 'sold' ? 'selected' : '' ?>>Sold</option>
                    <option value="pending" <?= $status === 'pending' ? 'selected' : '' ?>>Pending</option>
                </select>
                
                <select name="type" class="w-full p-3 border border-gray-300 dark:border-gray-600 rounded-lg text-sm bg-white dark:bg-gray-700 text-gray-900 dark:text-gray-100">
                    <option value="">All Types</option>
                    <option value="apartment" <?= $type === 'apartment' ? 'selected' : '' ?>>Apartment</option>
                    <option value="duplex" <?= $type === 'duplex' ? 'selected' : '' ?>>Duplex</option>
                    <option value="bungalow" <?= $type === 'bungalow' ? 'selected' : '' ?>>Bungalow</option>
                </select>
                
                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white p-3 rounded-lg text-sm font-medium transition-colors">
                    🔍 Filter
                </button>
            </div>
        </form>

        <!-- Properties Section -->
        <!-- Desktop Table View -->
        <div class="hidden md:block bg-white dark:bg-gray-800 rounded-lg shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 dark:bg-gray-700">
                        <tr>
                            <th class="p-4 text-left font-semibold text-gray-700 dark:text-gray-300">Property</th>
                            <th class="p-4 text-left font-semibold text-gray-700 dark:text-gray-300">Price</th>
                            <th class="p-4 text-left font-semibold text-gray-700 dark:text-gray-300">Status</th>
                            <th class="p-4 text-left font-semibold text-gray-700 dark:text-gray-300">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($properties as $property): ?>
                        <tr class="border-t border-gray-200 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
                            <td class="p-4">
                                <div class="font-medium text-gray-900 dark:text-gray-100"><?= htmlspecialchars($property['title']) ?></div>
                                <div class="text-gray-500 dark:text-gray-400 text-sm"><?= htmlspecialchars($property['city']) ?></div>
                            </td>
                            <td class="p-4 font-semibold text-green-600 dark:text-green-400">
                                ₦<?= number_format($property['price']) ?>
                            </td>
                            <td class="p-4">
                                <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                                    <?= htmlspecialchars($property['status']) ?>
                                </span>
                            </td>
                            <td class="p-4 space-x-2">
                                <a href="edit_property.php?id=<?= $property['id'] ?>" class="text-blue-600 hover:text-blue-800 text-sm font-medium">Edit</a>
                                <a href="delete_property.php?id=<?= $property['id'] ?>" 
                                   onclick="return confirm('Are you sure?')" 
                                   class="text-red-600 hover:text-red-800 text-sm font-medium">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden space-y-3">
            <?php foreach ($properties as $property): ?>
            <div class="bg-white dark:bg-gray-800 rounded-lg p-4 shadow-sm">
                <div class="flex justify-between items-start mb-2">
                    <h3 class="font-semibold text-gray-900 dark:text-gray-100 text-base"><?= htmlspecialchars($property['title']) ?></h3>
                    <span class="inline-flex px-2 py-1 text-xs font-medium rounded-full bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200">
                        <?= htmlspecialchars($property['status']) ?>
                    </span>
                </div>
                <div class="text-sm text-gray-600 dark:text-gray-400 mb-2">
                    📍 <?= htmlspecialchars($property['city']) ?>
                </div>
                <div class="text-lg font-bold text-green-600 dark:text-green-400 mb-3">
                    ₦<?= number_format($property['price']) ?>
                </div>
                <div class="flex space-x-3">
                    <a href="edit_property.php?id=<?= $property['id'] ?>" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 px-3 rounded-lg text-sm font-medium transition-colors">
                        ✏️ Edit
                    </a>
                    <a href="delete_property.php?id=<?= $property['id'] ?>" 
                       onclick="return confirm('Are you sure?')" 
                       class="flex-1 bg-red-600 hover:bg-red-700 text-white text-center py-2 px-3 rounded-lg text-sm font-medium transition-colors">
                        🗑️ Delete
                    </a>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
            
        <!-- Pagination -->
        <?php if ($totalPages > 1): ?>
        <div class="flex justify-center mt-6 p-4">
            <div class="flex space-x-1">
                <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
                   class="px-3 py-2 rounded-lg text-sm font-medium transition-colors <?= $i == $page ? 'bg-blue-600 text-white' : 'bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600' ?>">
                    <?= $i ?>
                </a>
                <?php endfor; ?>
            </div>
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
            document.body.style.overflow = 'hidden';
            setTimeout(() => sidebar.classList.add('show'), 10);
        } else {
            sidebar.classList.remove('show');
            document.body.style.overflow = '';
            setTimeout(() => wrapper.classList.add('hidden'), 300);
        }
    }

    function toggleDark() {
        document.documentElement.classList.toggle('dark');
        const isDark = document.documentElement.classList.contains('dark');
        localStorage.setItem('theme', isDark ? 'dark' : 'light');
        
        console.log('Theme toggled to:', isDark ? 'dark' : 'light');
        console.log('HTML classes:', document.documentElement.className);
        
        // Update button text and icon
        const themeIcon = document.getElementById('themeIcon');
        const themeText = document.getElementById('themeText');
        if (themeIcon && themeText) {
            themeIcon.textContent = isDark ? '☀️' : '🌙';
            themeText.textContent = isDark ? 'Light Mode' : 'Dark Mode';
        }
    }

    // Theme already initialized in head
    
    // Update button text on page load
    document.addEventListener('DOMContentLoaded', function() {
        const isDarkMode = document.documentElement.classList.contains('dark');
        const themeIcon = document.getElementById('themeIcon');
        const themeText = document.getElementById('themeText');
        if (themeIcon && themeText) {
            themeIcon.textContent = isDarkMode ? '☀️' : '🌙';
            themeText.textContent = isDarkMode ? 'Light Mode' : 'Dark Mode';
        }
    });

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