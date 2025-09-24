<?php
require_once 'auth.php';
require_once 'includes/db.php';
$currentPage = 'external_properties.php';

// Pagination setup
$itemsPerPage = 10;
$page = isset($_GET['page']) && is_numeric($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $itemsPerPage;

// Get total and fetch properties with 'pending' status
$countStmt = $pdo->query("SELECT COUNT(*) FROM properties WHERE status = 'pending'");
$totalItems = $countStmt->fetchColumn();
$totalPages = ceil($totalItems / $itemsPerPage);

$stmt = $pdo->prepare("SELECT * FROM properties WHERE status = 'pending' ORDER BY created_at DESC LIMIT :limit OFFSET :offset");
$stmt->bindValue(':limit', $itemsPerPage, PDO::PARAM_INT);
$stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
$stmt->execute();
$properties = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>External Properties</title>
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
      <h1 class="text-xl font-bold">External Properties</h1>
    </div>

    <!-- Page Title -->
    <h1 class="text-2xl md:text-3xl font-bold mb-6">📥 Pending Property Submissions</h1>

    <!-- Properties Table -->
    <div class="bg-white dark:bg-gray-800 shadow-md rounded overflow-x-auto">
      <table class="min-w-full text-sm text-left hidden md:table">
        <thead class="bg-gray-200 dark:bg-gray-700">
          <tr>
            <th class="px-4 py-2">Title</th>
            <th class="px-4 py-2">City</th>
            <th class="px-4 py-2">Price</th>
            <th class="px-4 py-2">Seller</th>
            <th class="px-4 py-2">Contact</th>
            <th class="px-4 py-2">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($properties as $property): ?>
            <tr class="border-t border-gray-300 dark:border-gray-700 hover:bg-gray-50 dark:hover:bg-gray-700">
              <td class="px-4 py-2 font-medium"><?= htmlspecialchars($property['title']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($property['city']) ?></td>
              <td class="px-4 py-2 font-semibold text-green-700 dark:text-green-400">₦<?= number_format($property['price']) ?></td>
              <td class="px-4 py-2"><?= htmlspecialchars($property['name']) ?></td>
              <td class="px-4 py-2">
                <?= htmlspecialchars($property['email']) ?><br>
                <span class="text-black dark:text-white"><?= htmlspecialchars($property['phone']) ?></span>
              </td>
              <td class="px-4 py-2 space-y-1">
                <a href="view_external_property.php?id=<?= $property['id'] ?>" class="text-blue-600 hover:underline block">Preview</a>
                <a href="approve_property.php?id=<?= $property['id'] ?>" class="text-green-600 hover:underline block">Approve</a>
                <a href="reject_property.php?id=<?= $property['id'] ?>" onclick="return confirm('Reject this property?')" class="text-red-600 hover:underline block">Reject</a>
              </td>
            </tr>
          <?php endforeach; ?>
          <?php if (empty($properties)): ?>
            <tr>
              <td colspan="6" class="text-center py-4 text-gray-600 dark:text-gray-300">No pending properties.</td>
            </tr>
          <?php endif; ?>
        </tbody>
      </table>

      <!-- Mobile Card View -->
      <div class="md:hidden p-4 space-y-4">
        <?php foreach ($properties as $property): ?>
          <div class="bg-white dark:bg-gray-800 rounded shadow p-4 space-y-2 border border-gray-200 dark:border-gray-700">
            <div class="font-bold text-lg"><?= htmlspecialchars($property['title']) ?></div>
            <div><strong>City:</strong> <?= htmlspecialchars($property['city']) ?></div>
            <div><strong>Price:</strong> ₦<?= number_format($property['price']) ?></div>
            <div><strong>Seller:</strong> <?= htmlspecialchars($property['name']) ?></div>
            <div><strong>Contact:</strong><br><?= htmlspecialchars($property['email']) ?><br><?= htmlspecialchars($property['phone']) ?></div>
            <div class="flex gap-2 mt-2">
              <a href="view_external_property.php?id=<?= $property['id'] ?>" class="px-3 py-1 bg-blue-600 text-white rounded">Preview</a>
              <a href="approve_property.php?id=<?= $property['id'] ?>" class="px-3 py-1 bg-green-600 text-white rounded">Approve</a>
              <a href="reject_property.php?id=<?= $property['id'] ?>" onclick="return confirm('Reject this property?')" class="px-3 py-1 bg-red-600 text-white rounded">Reject</a>
            </div>
          </div>
        <?php endforeach; ?>
        <?php if (empty($properties)): ?>
          <div class="text-center py-4 text-gray-600 dark:text-gray-300">No pending properties.</div>
        <?php endif; ?>
      </div>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <div class="flex justify-center mt-4 space-x-2">
        <?php for ($i = 1; $i <= $totalPages; $i++): ?>
          <a href="?page=<?= $i ?>"
             class="px-3 py-1 rounded border <?= $i == $page ? 'bg-blue-600 text-white' : 'bg-white dark:bg-gray-700 text-gray-800 dark:text-white' ?>">
            <?= $i ?>
          </a>
        <?php endfor; ?>
      </div>
    <?php endif; ?>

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


</script>

</body>
</html>
