<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/db.php';
require_once 'auth.php';
require_once 'includes/helpers.php';

// Only admin can manage reviews
if ($_SESSION['user_role'] !== 'admin') {
    $_SESSION['flash'] = [
        'type' => 'danger',
        'message' => 'Unauthorized access.'
    ];
    header('Location: index.php');
    exit;
}

// Handle add/update/delete POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $property_id = (int)($_POST['property_id'] ?? 0);
            $name = trim($_POST['reviewer_name'] ?? '');
            $rating = (int)($_POST['rating'] ?? 0);
            $review = trim($_POST['review_text'] ?? '');

            if ($property_id && $name && $rating >= 1 && $rating <= 5 && $review) {
                $stmt = $pdo->prepare("
                    INSERT INTO property_reviews (property_id, reviewer_name, rating, review_text)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$property_id, $name, $rating, $review]);
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Review added successfully.'
                ];
                header("Location: admin_reviews.php");
                exit;
            }
        }

        if ($_POST['action'] === 'update' && isset($_POST['id'])) {
            $id = (int)$_POST['id'];
            $property_id = (int)($_POST['property_id'] ?? 0);
            $name = trim($_POST['reviewer_name'] ?? '');
            $rating = (int)($_POST['rating'] ?? 0);
            $review = trim($_POST['review_text'] ?? '');

            if ($id && $property_id && $name && $rating >= 1 && $rating <= 5 && $review) {
                $stmt = $pdo->prepare("
                    UPDATE property_reviews
                    SET property_id = ?, reviewer_name = ?, rating = ?, review_text = ?
                    WHERE id = ?
                ");
                $stmt->execute([$property_id, $name, $rating, $review, $id]);
                $_SESSION['flash'] = [
                    'type' => 'success',
                    'message' => 'Review updated successfully.'
                ];
                header("Location: admin_reviews.php");
                exit;
            }
        }

        if ($_POST['action'] === 'delete' && isset($_POST['id'])) {
            $stmt = $pdo->prepare("DELETE FROM property_reviews WHERE id = ?");
            $stmt->execute([(int)$_POST['id']]);
            $_SESSION['flash'] = [
                'type' => 'success',
                'message' => 'Review deleted successfully.'
            ];
            header("Location: admin_reviews.php");
            exit;
        }
    }
}

// Fetch properties for dropdown
$properties = $pdo->query("SELECT id, title, city FROM properties ORDER BY title ASC")->fetchAll();

// Fetch all reviews with property info
$reviews = $pdo->query("
    SELECT r.*, p.title AS property_title, p.city, p.price
    FROM property_reviews r
    JOIN properties p ON r.property_id = p.id
    ORDER BY r.created_at DESC
")->fetchAll();

// Load review for editing if edit_id is set
$edit_review = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM property_reviews WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_review = $stmt->fetch();
}

$currentPage = 'admin_reviews.php';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Customer Reviews</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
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
    <style>
        @media (max-width: 768px) {
            .mobile-table-cell {
                display: block;
                width: 100%;
                padding: 0.5rem;
                border-bottom: 1px solid #e5e7eb;
            }
            .mobile-table-cell::before {
                content: attr(data-label);
                font-weight: 600;
                display: inline-block;
                width: 120px;
                color: #6b7280;
            }
            .mobile-table-row {
                display: block;
                margin-bottom: 1rem;
                border: 1px solid #e5e7eb;
                border-radius: 0.5rem;
            }
            .mobile-form-stack {
                display: flex;
                flex-direction: column;
                gap: 1rem;
            }
        }
    </style>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">

<div class="flex min-h-screen">
    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex md:flex-col w-64 bg-white dark:bg-gray-800 p-6 shadow-md fixed h-full z-30">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <!-- Mobile Sidebar Toggle -->
    <div id="mobileSidebarWrapper" class="md:hidden fixed inset-0 z-50 hidden">
        <div class="absolute inset-0 bg-black bg-opacity-50" onclick="toggleSidebar()"></div>
        <aside id="mobileSidebar" class="fixed left-0 top-0 w-64 bg-white dark:bg-gray-800 h-full p-6 shadow-md transform transition-transform duration-300 -translate-x-full z-50 overflow-y-auto">
            <button onclick="toggleSidebar()" class="mb-4 text-red-500 font-bold text-lg">× Close</button>
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 ml-0 md:ml-64 p-4 md:p-6">
        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between mb-4 p-2 bg-white dark:bg-gray-800 rounded shadow">
            <button onclick="toggleSidebar()" class="text-xl">☰</button>
            <h1 class="text-lg font-bold">Customer Reviews</h1>
        </div>

        <!-- Page Header -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold">⭐️ Customer Reviews</h1>
        </div>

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

        <!-- Review Form -->
        <div class="bg-white dark:bg-gray-800 rounded shadow p-4 mb-6">
            <h2 class="text-xl font-semibold mb-4"><?= $edit_review ? "Edit Review" : "Add New Review" ?></h2>
            <form method="post" action="" class="mobile-form-stack">
                <input type="hidden" name="action" value="<?= $edit_review ? "update" : "add" ?>" />
                <?php if ($edit_review): ?>
                    <input type="hidden" name="id" value="<?= (int)$edit_review['id'] ?>" />
                <?php endif; ?>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Property
                        </label>
                        <select name="property_id" required
                                class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                            <option value="">Select a property...</option>
                            <?php foreach ($properties as $p): ?>
                                <option value="<?= $p['id'] ?>"
                                    <?= ($edit_review && $edit_review['property_id'] == $p['id']) ? 'selected' : '' ?>>
                                    <?= htmlspecialchars($p['title']) ?> - <?= htmlspecialchars($p['city']) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Reviewer Name
                        </label>
                        <input type="text" name="reviewer_name" required 
                               value="<?= htmlspecialchars($edit_review['reviewer_name'] ?? '') ?>"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                </div>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                            Rating (1-5)
                        </label>
                        <input type="number" name="rating" min="1" max="5" required
                               value="<?= htmlspecialchars($edit_review['rating'] ?? '') ?>"
                               class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white">
                    </div>
                </div>
                
                <div>
                    <label class="block mb-2 text-sm font-medium text-gray-900 dark:text-white">
                        Review Text
                    </label>
                    <textarea name="review_text" required rows="4"
                              class="bg-gray-50 border border-gray-300 text-gray-900 text-sm rounded-lg focus:ring-blue-500 focus:border-blue-500 block w-full p-2.5 dark:bg-gray-700 dark:border-gray-600 dark:placeholder-gray-400 dark:text-white"><?= htmlspecialchars($edit_review['review_text'] ?? '') ?></textarea>
                </div>
                
                <div class="flex gap-2">
                    <button type="submit"
                            class="text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                        <?= $edit_review ? "Update Review" : "Add Review" ?>
                    </button>
                    
                    <?php if ($edit_review): ?>
                        <a href="admin_reviews.php"
                           class="text-gray-900 bg-white border border-gray-300 focus:outline-none hover:bg-gray-100 focus:ring-4 focus:ring-gray-200 font-medium rounded-lg text-sm px-5 py-2.5 dark:bg-gray-800 dark:text-white dark:border-gray-600 dark:hover:bg-gray-700 dark:hover:border-gray-600 dark:focus:ring-gray-700">
                            Cancel
                        </a>
                    <?php endif; ?>
                </div>
            </form>
        </div>

        <!-- Reviews Table -->
        <div class="bg-white dark:bg-gray-800 rounded shadow overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-sm md:table">
                    <thead class="bg-gray-200 dark:bg-gray-700 hidden md:table-header-group">
                        <tr>
                            <th class="p-3 text-left">Property</th>
                            <th class="p-3 text-left">Reviewer</th>
                            <th class="p-3 text-left">Rating</th>
                            <th class="p-3 text-left">Review</th>
                            <th class="p-3 text-left">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (count($reviews) > 0): ?>
                            <?php foreach ($reviews as $r): ?>
                                <tr class="border-b border-gray-200 dark:border-gray-700 md:table-row mobile-table-row">
                                    <td class="p-3 md:table-cell mobile-table-cell" data-label="Property">
                                        <div class="font-medium"><?= htmlspecialchars($r['property_title']) ?></div>
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            <?= htmlspecialchars($r['city']) ?> • ₦<?= number_format($r['price']) ?>
                                        </div>
                                    </td>
                                    <td class="p-3 md:table-cell mobile-table-cell" data-label="Reviewer">
                                        <?= htmlspecialchars($r['reviewer_name']) ?>
                                    </td>
                                    <td class="p-3 md:table-cell mobile-table-cell" data-label="Rating">
                                        <?= str_repeat('⭐', (int)$r['rating']) ?>
                                    </td>
                                    <td class="p-3 md:table-cell mobile-table-cell" data-label="Review">
                                        <?= nl2br(htmlspecialchars($r['review_text'])) ?>
                                    </td>
                                    <td class="p-3 md:table-cell mobile-table-cell" data-label="Actions">
                                        <div class="flex flex-col md:flex-row gap-2">
                                            <form method="get" class="flex-1">
                                                <input type="hidden" name="edit_id" value="<?= (int)$r['id'] ?>" />
                                                <button type="submit"
                                                        class="w-full text-white bg-blue-700 hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 font-medium rounded-lg text-sm px-3 py-1.5 dark:bg-blue-600 dark:hover:bg-blue-700 focus:outline-none dark:focus:ring-blue-800">
                                                    Edit
                                                </button>
                                            </form>
                                            
                                            <form method="post" class="flex-1" onsubmit="return confirm('Delete this review?');">
                                                <input type="hidden" name="action" value="delete" />
                                                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                                                <button type="submit"
                                                        class="w-full text-white bg-red-700 hover:bg-red-800 focus:ring-4 focus:ring-red-300 font-medium rounded-lg text-sm px-3 py-1.5 dark:bg-red-600 dark:hover:bg-red-700 focus:outline-none dark:focus:ring-red-800">
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="5" class="p-4 text-center text-gray-500 dark:text-gray-400">
                                    No reviews found.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>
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

    function toggleDark() {
        document.documentElement.classList.toggle('dark');
        localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
    }


</script>

</body>
</html>