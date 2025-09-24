<?php
// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Get current page and user role
$currentPage = basename($_SERVER['PHP_SELF']);
$userRole = $_SESSION['user_role'] ?? 'admin';
$userName = $_SESSION['user_name'] ?? 'Admin';

// Get site logo from settings if not already loaded
if (!isset($siteLogo)) {
    require_once __DIR__ . '/settings_helper.php';
    require_once __DIR__ . '/db.php';
    $siteLogo = get_setting($pdo, 'site_logo', '');
}

// Logo path handling with multiple fallbacks
$logoPath = '';
if (!empty($siteLogo)) {
    $logoRelativePath = 'uploads/settings/' . ltrim($siteLogo, '/');
    $logoAbsolutePath = __DIR__ . '/../' . $logoRelativePath;
    
    // Verify file exists and is readable
    if (@is_readable($logoAbsolutePath)) {
        $logoPath = $logoRelativePath;
    }
}

// Generate user initials fallback
$userInitial = strtoupper(substr($userName, 0, 1));
$fallbackColors = ['bg-blue-500', 'bg-green-500', 'bg-purple-500'];
$fallbackColor = $fallbackColors[ord($userInitial) % count($fallbackColors)];
?>
<!-- Sidebar Container -->
<div class="h-full flex flex-col">

    <!-- Header with Logo and User Info -->
    <div class="flex items-center mb-6 pb-6 border-b border-gray-200 dark:border-gray-700 px-3">
        <!-- Logo with multiple fallback options -->
        <div class="w-10 h-10 rounded-full overflow-hidden mr-3 flex-shrink-0 <?= empty($logoPath) ? $fallbackColor : 'bg-gray-100 dark:bg-gray-700' ?>">
            <?php if (!empty($logoPath)): ?>
                <img src="<?= htmlspecialchars($logoPath) ?>" 
                     alt="Company Logo" 
                     class="w-full h-full object-cover"
                     onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';">
                <div class="w-full h-full flex items-center justify-center text-white font-bold" style="display:none;">
                    <?= $userInitial ?>
                </div>
            <?php else: ?>
                <div class="w-full h-full flex items-center justify-center text-white font-bold">
                    <?= $userInitial ?>
                </div>
            <?php endif; ?>
        </div>
        
        <!-- User Information -->
        <div class="min-w-0">
            <h2 class="text-lg font-bold text-gray-900 dark:text-white truncate"><?= htmlspecialchars($userName) ?></h2>
            <p class="text-xs text-gray-500 dark:text-gray-400 truncate"><?= htmlspecialchars(ucfirst($userRole)) ?></p>
        </div>
    </div>

    <!-- Navigation Menu -->
    <nav class="flex-1 space-y-1 text-sm px-2 overflow-y-auto">
        <a href="dashboard.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'dashboard.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">🏠</span> Dashboard
        </a>

        <a href="properties.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'properties.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">🏢</span> Properties
        </a>

        <a href="agents.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'agents.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">👤</span> Agents
        </a>

        <a href="users.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'users.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">👥</span> User Management
        </a>

        <a href="leads.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'leads.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">📨</span> Leads
        </a>

        <a href="job_applications.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'job_applications.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">💼</span> Job Applications
        </a>

        <a href="external_properties.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'external_properties.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">🌐</span> External Properties
        </a>

        <a href="approval_logs.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'approval_logs.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">✔️</span> Approval Logs
        </a>

        <a href="rejection_logs.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'rejection_logs.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">❌</span> Rejection Logs
        </a>

        <a href="admin_reviews.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'admin_reviews.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">⭐️</span> Customer Reviews
        </a>

        <a href="settings.php"
           class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'settings.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
           <span class="mr-3">⚙️</span> Settings
        </a>

        <?php if ($userRole === 'admin'): ?>
            <a href="activity_logs.php"
               class="flex items-center px-3 py-2 rounded-lg <?= $currentPage === 'activity_logs.php' ? 'bg-blue-600 text-white' : 'hover:bg-gray-200 dark:hover:bg-gray-700' ?> transition-colors duration-200">
               <span class="mr-3">🕵️</span> Activity Logs
            </a>
        <?php endif; ?>
    </nav>

    <!-- Bottom Actions -->
    <div class="pt-2 pb-4 px-3 space-y-2 border-t border-gray-200 dark:border-gray-700">
        <a href="logout.php" 
           class="flex items-center justify-center px-3 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors duration-200">
           <span class="mr-2">🚪</span> Logout
        </a>
        
        <button onclick="toggleDark()"
                class="flex items-center justify-center w-full px-3 py-2 bg-blue-600 hover:bg-blue-700 text-white rounded-lg transition-colors duration-200 text-center">
            <span class="mr-2" id="themeIcon">🌙</span><span id="themeText">Light Mode</span>
        </button>
    </div>
</div>

<script>
// Global dark mode toggle function
function toggleDark() {
    document.documentElement.classList.toggle('dark');
    const isDark = document.documentElement.classList.contains('dark');
    localStorage.setItem('theme', isDark ? 'dark' : 'light');
    
    // Update button text and icon
    const themeIcon = document.getElementById('themeIcon');
    const themeText = document.getElementById('themeText');
    if (themeIcon && themeText) {
        themeIcon.textContent = isDark ? '☀️' : '🌙';
        themeText.textContent = isDark ? 'Light Mode' : 'Dark Mode';
    }
}

// Initialize theme - check localStorage first
const isDarkMode = localStorage.getItem('theme') !== 'light';
if (isDarkMode) {
    document.documentElement.classList.add('dark');
} else {
    document.documentElement.classList.remove('dark');
}

// Update button text on page load
document.addEventListener('DOMContentLoaded', function() {
    const themeIcon = document.getElementById('themeIcon');
    const themeText = document.getElementById('themeText');
    if (themeIcon && themeText) {
        themeIcon.textContent = isDarkMode ? '☀️' : '🌙';
        themeText.textContent = isDarkMode ? 'Light Mode' : 'Dark Mode';
    }
});

// Fallback function for logo errors
function getInitialsFallback(initial, colorClass) {
    const fallback = document.createElement('div');
    fallback.className = `w-full h-full flex items-center justify-center ${colorClass} text-white font-bold`;
    fallback.textContent = initial;
    return fallback;
}
</script>