<?php
session_start();
require_once 'includes/db.php';

$error = '';

// Get site logo from settings
require_once 'includes/settings_helper.php';

$siteLogo = get_setting($pdo, 'site_logo', '');
$siteName = get_setting($pdo, 'site_name', 'CMS Login');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (!empty($email) && !empty($password)) {
        $stmt = $pdo->prepare("SELECT id, name, email, password, role FROM users WHERE email = ? AND is_active = 1");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_role'] = $user['role'];
            $_SESSION['user_name'] = $user['name'];

            header("Location: dashboard.php");
            exit;
        } else {
            $error = 'Invalid email or password.';
        }
    } else {
        $error = 'Please fill in both fields.';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Bricks and Tower Admin</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="shortcut icon" href="<?= $siteLogo ? 'uploads/settings/' . htmlspecialchars($siteLogo) : '../favicon.png' ?>" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class'
        }
    </script>
    <script>
        // Initialize theme immediately to prevent flash
        const isDarkMode = localStorage.getItem('theme') !== 'light';
        if (isDarkMode) {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="bg-gray-900 dark:bg-gray-900 text-white flex items-center justify-center min-h-screen">

<div class="w-full max-w-sm p-6 bg-gradient-to-br from-blue-900 via-gray-800 to-gray-900 rounded-xl shadow-2xl border border-gray-700">
    <!-- Logo -->
    <div class="mb-6 text-center">
        <?php if ($siteLogo): ?>
            <img src="uploads/settings/<?= htmlspecialchars($siteLogo) ?>" alt="<?= htmlspecialchars($siteName) ?>" class="w-32 h-32 mx-auto mb-2 object-contain rounded-lg" style="filter: drop-shadow(0 12px 24px rgba(255, 255, 255, 1));">
        <?php else: ?>
            <div class="w-32 h-32 mx-auto mb-2 bg-blue-600 rounded-lg flex items-center justify-center shadow-lg">
                <span class="text-white text-3xl font-bold"><?= strtoupper(substr($siteName, 0, 1)) ?></span>
            </div>
        <?php endif; ?>
        <h2 class="text-xl font-semibold">Welcome Back</h2>
        <p class="text-gray-400 text-sm"><?= htmlspecialchars($siteName) ?></p>
    </div>

    <!-- Error message -->
    <?php if ($error): ?>
        <div class="bg-red-100 text-red-700 px-4 py-2 rounded mb-4 text-sm dark:bg-red-200">
            <?= htmlspecialchars($error) ?>
        </div>
    <?php endif; ?>

    <!-- Login form -->
    <form method="POST" action="login.php" class="space-y-4">
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" required
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded focus:outline-none focus:ring focus:ring-blue-500 text-white">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full px-3 py-2 bg-gray-700 border border-gray-600 rounded focus:outline-none focus:ring focus:ring-blue-500 text-white">
        </div>
        <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded font-semibold">
            Login
        </button>
    </form>
</div>

</body>
</html>
