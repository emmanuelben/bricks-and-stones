 <?php 
if (!isset($_SESSION)) session_start(); 
$currentPage = basename($_SERVER['PHP_SELF']);
?>

<!-- Header Component -->
<?php if (!empty($pageTitle)): ?>
<header class="flex justify-between items-center mb-6">
    <h1 class="text-3xl font-bold text-gray-800 dark:text-gray-100">
        <?= htmlspecialchars($pageTitle) ?>
    </h1>

    <?php if ($currentPage !== 'agents.php'): ?>
    <div class="space-x-2">
        <a href="add_property.php" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
            + Add Property
        </a>
        <a href="logout.php" class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded text-sm">
            Logout
        </a>
        <button onclick="toggleDark()" class="bg-gray-300 dark:bg-gray-700 text-black dark:text-white px-3 py-2 rounded text-sm">
            Toggle Dark
        </button>
    </div>
    <?php endif; ?>

</header>
<?php endif; ?>
