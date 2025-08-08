<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$currentPage = basename($_SERVER['PHP_SELF']);
$userRole = $_SESSION['user_role'] ?? 'admin'; // Default to 'admin' if not set
?>

<h2 class="text-2xl font-bold text-gray-900 dark:text-white mb-6">CMS Admin</h2>

<nav class="space-y-3 text-sm">
  <a href="dashboard.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'dashboard.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     🏠 Dashboard
  </a>

  <a href="properties.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'properties.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     🏢 Properties
  </a>

  <a href="agents.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'agents.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     👤 Agents
  </a>

  <a href="users.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'users.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     👤 User Management
  </a>

  <a href="leads.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'leads.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     📨 Leads
  </a>

  <a href="external_properties.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'external_properties.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     🌐 External Properties
  </a>

  <a href="approval_logs.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'approval_logs.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     ✔️ Approval Logs
  </a>

  <a href="rejection_logs.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'rejection_logs.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     ❌ Rejection Logs
  </a>

  <!-- New Admin Reviews Link -->
  <a href="admin_reviews.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'admin_reviews.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     ⭐️ Customer Reviews
  </a>

  <a href="settings.php"
     class="block px-3 py-2 rounded <?= $currentPage === 'settings.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
     ⚙️ Settings
  </a>

  <?php if ($userRole === 'admin'): ?>
    <a href="activity_logs.php"
       class="block px-3 py-2 rounded <?= $currentPage === 'activity_logs.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?>">
       🕵️ Activity Logs
    </a>
  <?php endif; ?>

  <a href="logout.php" class="block px-3 py-2 bg-red-600 text-white rounded">🚪 Logout</a>

  <button onclick="toggleDark()"
          class="block w-full text-left px-3 py-2 bg-gray-300 dark:bg-gray-700 text-black dark:text-white rounded">
    🌙 Toggle Dark
  </button>
</nav>
