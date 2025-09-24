<?php
require_once 'includes/db.php';
require_once 'auth.php';

$currentPage = 'settings.php';
$pageTitle = "Site Settings";

require_once 'includes/settings_helper.php';

$siteName = get_setting($pdo, 'site_name', 'My CMS');
$adminEmail = get_setting($pdo, 'admin_email', 'admin@example.com');
$footerText = get_setting($pdo, 'footer_text', '© 2025 My CMS. All rights reserved.');
$facebook = get_setting($pdo, 'facebook', '');
$twitter = get_setting($pdo, 'twitter', '');
$instagram = get_setting($pdo, 'instagram', '');
$maintenanceMode = get_setting($pdo, 'maintenance_mode', '0');
$logo = get_setting($pdo, 'site_logo', '');
$agentPhone = get_setting($pdo, 'agent_phone', '+2348012345678'); // NEW
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($pageTitle) ?></title>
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
        
        function toggleSidebar() {
            document.getElementById('mobileSidebar').classList.toggle('hidden');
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

        function previewLogo(input) {
            const preview = document.getElementById('logoPreview');
            const file = input.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = e => {
                    preview.src = e.target.result;
                    preview.classList.remove('hidden');
                };
                reader.readAsDataURL(file);
            }
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-white">
<div class="flex min-h-screen">
    <aside class="hidden md:flex md:flex-col w-64 bg-white dark:bg-gray-800 p-6 shadow-md fixed h-full">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <div id="mobileSidebar" class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden">
        <aside class="w-64 bg-white dark:bg-gray-800 h-full p-6 shadow-md">
            <button onclick="toggleSidebar()" class="mb-4 text-red-500 font-bold text-lg">× Close</button>
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>

    <main class="flex-1 flex flex-col ml-0 md:ml-64 p-4 md:p-6">
        <div class="md:hidden flex items-center justify-between mb-4">
            <button onclick="toggleSidebar()" class="text-2xl">☰</button>
            <h1 class="text-xl font-bold"><?= htmlspecialchars($pageTitle) ?></h1>
        </div>

        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl md:text-3xl font-bold">⚙️ Site Settings</h1>
        </div>

        <?php if (isset($_GET['saved'])): ?>
            <div class="mb-4 bg-green-100 text-green-800 px-4 py-2 rounded border border-green-300">
                Settings saved successfully.
            </div>
        <?php elseif (isset($_GET['error']) && $_GET['error'] === 'missing'): ?>
            <div class="mb-4 bg-yellow-100 text-yellow-800 px-4 py-2 rounded border border-yellow-300">
                Please fill in all fields.
            </div>
        <?php elseif (isset($_GET['error'])): ?>
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded border border-red-300">
                Error saving settings.
            </div>
        <?php endif; ?>

        <form action="save_settings.php" method="post" enctype="multipart/form-data" class="space-y-6 max-w-3xl w-full bg-white dark:bg-gray-800 p-6 rounded shadow">

            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <label for="site_name" class="w-full md:w-1/4 font-medium">Site Name</label>
                <input type="text" id="site_name" name="site_name" required
                       class="w-full md:flex-1 px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700"
                       value="<?= htmlspecialchars($siteName) ?>">
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <label for="admin_email" class="w-full md:w-1/4 font-medium">Admin Email</label>
                <input type="email" id="admin_email" name="admin_email" required
                       class="w-full md:flex-1 px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700"
                       value="<?= htmlspecialchars($adminEmail) ?>">
            </div>

            <!-- NEW: Agent WhatsApp Number -->
            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <label for="agent_phone" class="w-full md:w-1/4 font-medium">Agent WhatsApp Number</label>
                <input type="text" id="agent_phone" name="agent_phone"
                       class="w-full md:flex-1 px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700"
                       value="<?= htmlspecialchars($agentPhone) ?>"
                       placeholder="+2348012345678">
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <label for="footer_text" class="w-full md:w-1/4 font-medium">Footer Text</label>
                <textarea id="footer_text" name="footer_text" rows="2"
                          class="w-full md:flex-1 px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700"><?= htmlspecialchars($footerText) ?></textarea>
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <label for="facebook" class="w-full md:w-1/4 font-medium">Facebook URL</label>
                <input type="url" id="facebook" name="facebook"
                       class="w-full md:flex-1 px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700"
                       value="<?= htmlspecialchars($facebook) ?>">
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <label for="twitter" class="w-full md:w-1/4 font-medium">Twitter/X URL</label>
                <input type="url" id="twitter" name="twitter"
                       class="w-full md:flex-1 px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700"
                       value="<?= htmlspecialchars($twitter) ?>">
            </div>

            <div class="flex flex-col md:flex-row md:items-center gap-4">
                <label for="instagram" class="w-full md:w-1/4 font-medium">Instagram URL</label>
                <input type="url" id="instagram" name="instagram"
                       class="w-full md:flex-1 px-4 py-2 rounded border dark:border-gray-600 bg-gray-50 dark:bg-gray-700"
                       value="<?= htmlspecialchars($instagram) ?>">
            </div>

            <div class="flex flex-col md:flex-row md:items-start gap-4">
                <label for="site_logo" class="w-full md:w-1/4 font-medium">Site Logo</label>
                <div class="w-full md:flex-1 space-y-2">
                    <input type="file" id="site_logo" name="site_logo" accept="image/*"
                           onchange="previewLogo(this)"
                           class="block w-full text-sm text-gray-700 dark:text-gray-200 file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:bg-blue-600 file:text-white hover:file:bg-blue-700">
                    <p class="text-sm text-gray-600 dark:text-gray-400">This logo will appear on the CMS login page, sidebar, and main website.</p>
                    <img id="logoPreview"
                         src="<?= $logo ? 'uploads/settings/' . htmlspecialchars($logo) : '' ?>"
                         alt="Site Logo"
                         class="h-16 <?= $logo ? '' : 'hidden' ?>">
                </div>
            </div>

            <div class="flex items-center gap-2">
                <input type="checkbox" id="maintenance_mode" name="maintenance_mode" value="1" <?= $maintenanceMode == '1' ? 'checked' : '' ?>>
                <label for="maintenance_mode" class="font-medium">Enable Maintenance Mode</label>
            </div>

            <div class="text-right">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded">
                    Save Settings
                </button>
            </div>

        </form>
    </main>
</div>
</body>
</html>
