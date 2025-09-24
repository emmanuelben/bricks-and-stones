<?php
require_once 'auth.php';
require_once 'includes/db.php';
$currentPage = 'job_applications.php';

// Handle delete action
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM job_applications WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: job_applications.php');
    exit;
}

// Fetch applications
$stmt = $pdo->query("SELECT * FROM job_applications ORDER BY created_at DESC");
$applications = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Job Applications</title>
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
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200">

<div class="flex min-h-screen">
    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex md:flex-col w-64 bg-white dark:bg-gray-800 p-6 shadow-md fixed h-full">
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
    <main class="flex-1 flex flex-col ml-0 md:ml-64 p-4 md:p-6">
        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between mb-4">
            <button onclick="toggleSidebar()" class="text-2xl">☰</button>
            <h1 class="text-xl font-bold">Job Applications</h1>
        </div>

        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl md:text-3xl font-bold">💼 Job Applications</h1>
            <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">
                <?= count($applications) ?> Applications
            </span>
        </div>

        <!-- Desktop Table View -->
        <div class="hidden md:block bg-white dark:bg-gray-800 rounded shadow overflow-hidden">
            <?php if (count($applications) > 0): ?>
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-200 dark:bg-gray-700">
                        <tr>
                            <th class="p-3 text-left">Name</th>
                            <th class="p-3 text-left">Position</th>
                            <th class="p-3 text-left">Contact</th>
                            <th class="p-3 text-left">CV</th>
                            <th class="p-3 text-left">Date</th>
                            <th class="p-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($applications as $app): ?>
                        <tr class="border-t border-gray-200 dark:border-gray-700">
                            <td class="p-3">
                                <div class="font-medium"><?= htmlspecialchars($app['name']) ?></div>
                            </td>
                            <td class="p-3 capitalize"><?= htmlspecialchars($app['position']) ?></td>
                            <td class="p-3">
                                <div><?= htmlspecialchars($app['email']) ?></div>
                                <div class="text-gray-500 text-xs"><?= htmlspecialchars($app['phone']) ?></div>
                            </td>
                            <td class="p-3">
                                <?php if (!empty($app['cv_file'])): ?>
                                    <a href="uploads/cvs/<?= htmlspecialchars($app['cv_file']) ?>" target="_blank" class="text-blue-600 hover:underline text-xs">
                                        📄 View CV
                                    </a>
                                <?php else: ?>
                                    <span class="text-gray-400 text-xs">No CV</span>
                                <?php endif; ?>
                            </td>
                            <td class="p-3"><?= date('M j, Y', strtotime($app['created_at'])) ?></td>
                            <td class="p-3">
                                <button onclick="viewApplication(<?= $app['id'] ?>)" class="text-blue-500 hover:underline text-xs mr-2">View</button>
                                <a href="?delete=<?= $app['id'] ?>" onclick="return confirm('Delete this application?')" class="text-red-500 hover:underline text-xs">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <?php else: ?>
            <div class="p-8 text-center text-gray-500">
                <div class="text-4xl mb-4">📄</div>
                <h3 class="text-lg font-medium mb-2">No Applications Yet</h3>
                <p>Job applications will appear here when candidates apply.</p>
            </div>
            <?php endif; ?>
        </div>

        <!-- Mobile Card View -->
        <div class="md:hidden space-y-4">
            <?php if (count($applications) > 0): ?>
                <?php foreach ($applications as $app): ?>
                <div class="bg-white dark:bg-gray-800 rounded shadow p-4">
                    <div class="font-bold text-lg mb-1"><?= htmlspecialchars($app['name']) ?></div>
                    <div class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                        <span class="font-medium">Position:</span> <?= htmlspecialchars($app['position']) ?>
                    </div>
                    <div class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                        <span class="font-medium">Email:</span> <?= htmlspecialchars($app['email']) ?>
                    </div>
                    <div class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                        <span class="font-medium">Phone:</span> <?= htmlspecialchars($app['phone']) ?>
                    </div>
                    <div class="text-sm text-gray-600 dark:text-gray-300 mb-1">
                        <span class="font-medium">CV:</span> 
                        <?php if (!empty($app['cv_file'])): ?>
                            <a href="uploads/cvs/<?= htmlspecialchars($app['cv_file']) ?>" target="_blank" class="text-blue-600 hover:underline">
                                📄 View CV
                            </a>
                        <?php else: ?>
                            <span class="text-gray-400">No CV uploaded</span>
                        <?php endif; ?>
                    </div>
                    <div class="text-sm text-gray-500 dark:text-gray-400 mb-2">
                        Applied: <?= date('M j, Y', strtotime($app['created_at'])) ?>
                    </div>
                    <div class="space-x-4">
                        <button onclick="viewApplication(<?= $app['id'] ?>)" class="text-blue-600 dark:text-blue-400 hover:underline text-sm">View Details</button>
                        <a href="?delete=<?= $app['id'] ?>" onclick="return confirm('Delete this application?')" class="text-red-600 dark:text-red-400 hover:underline text-sm">Delete</a>
                    </div>
                </div>
                <?php endforeach; ?>
            <?php else: ?>
            <div class="bg-white dark:bg-gray-800 rounded shadow p-8 text-center text-gray-500">
                <div class="text-4xl mb-4">📄</div>
                <h3 class="text-lg font-medium mb-2">No Applications Yet</h3>
                <p>Job applications will appear here when candidates apply.</p>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- Application Modal -->
<div id="applicationModal" class="fixed inset-0 bg-black bg-opacity-50 z-50 hidden">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div class="bg-white dark:bg-gray-800 rounded-lg max-w-2xl w-full max-h-96 overflow-y-auto">
            <div class="p-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Application Details</h3>
                    <button onclick="closeModal()" class="text-gray-500 hover:text-gray-700">×</button>
                </div>
                <div id="applicationContent"></div>
            </div>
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

function viewApplication(id) {
    const applications = <?= json_encode($applications) ?>;
    const app = applications.find(a => a.id == id);
    
    const cvLink = app.cv_file ? `<a href="uploads/cvs/${app.cv_file}" target="_blank" class="text-blue-600 hover:underline">📄 View CV</a>` : '<span class="text-gray-400">No CV uploaded</span>';
    
    document.getElementById('applicationContent').innerHTML = `
        <div class="space-y-4">
            <div><strong>Name:</strong> ${app.name}</div>
            <div><strong>Email:</strong> ${app.email}</div>
            <div><strong>Phone:</strong> ${app.phone}</div>
            <div><strong>Position:</strong> ${app.position}</div>
            <div><strong>CV:</strong> ${cvLink}</div>
            <div><strong>Applied:</strong> ${new Date(app.created_at).toLocaleDateString()}</div>
            <div><strong>Message:</strong><br><div class="mt-2 p-3 bg-gray-100 dark:bg-gray-700 rounded">${app.message}</div></div>
        </div>
    `;
    document.getElementById('applicationModal').classList.remove('hidden');
}

function closeModal() {
    document.getElementById('applicationModal').classList.add('hidden');
}
</script>
</body>
</html>classList.add('hidden');
}
</script>
</body>
</html>