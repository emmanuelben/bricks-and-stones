<?php
require_once 'includes/db.php';
require_once 'auth.php';

// Utility: Save a key-value pair in the `settings` table
function save_setting($pdo, $key, $value) {
    $stmt = $pdo->prepare("INSERT INTO settings (`key`, `value`) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE value = VALUES(value)");
    return $stmt->execute([$key, $value]);
}

// Utility: Fetch a single setting
function get_setting($pdo, $key, $default = '') {
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = ?");
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value !== false ? $value : $default;
}

try {
    // Basic validation
    if (empty($_POST['site_name']) || empty($_POST['admin_email'])) {
        header("Location: settings.php?error=missing");
        exit;
    }

    // Gather posted data
    $siteName   = $_POST['site_name'];
    $adminEmail = $_POST['admin_email'];
    $footerText = $_POST['footer_text'] ?? '';
    $facebook   = $_POST['facebook'] ?? '';
    $twitter    = $_POST['twitter'] ?? '';
    $instagram  = $_POST['instagram'] ?? '';
    $maintenance = isset($_POST['maintenance_mode']) ? '1' : '0';

    // Save all settings
    save_setting($pdo, 'site_name', $siteName);
    save_setting($pdo, 'admin_email', $adminEmail);
    save_setting($pdo, 'footer_text', $footerText);
    save_setting($pdo, 'facebook', $facebook);
    save_setting($pdo, 'twitter', $twitter);
    save_setting($pdo, 'instagram', $instagram);
    save_setting($pdo, 'maintenance_mode', $maintenance);

    // ✅ Handle logo upload
    if (!empty($_FILES['site_logo']['name'])) {
        $uploadDir = __DIR__ . '/uploads/settings/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $allowed = ['jpg', 'jpeg', 'png', 'webp', 'svg'];
        $ext = strtolower(pathinfo($_FILES['site_logo']['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed)) {
            header("Location: settings.php?error=invalid_logo");
            exit;
        }

        // Delete existing logo (if any)
        $oldLogo = get_setting($pdo, 'site_logo');
        if ($oldLogo && file_exists($uploadDir . $oldLogo)) {
            unlink($uploadDir . $oldLogo);
        }

        // Save new logo
        $newFileName = 'logo_' . time() . '.' . $ext;
        $targetPath = $uploadDir . $newFileName;

        if (move_uploaded_file($_FILES['site_logo']['tmp_name'], $targetPath)) {
            save_setting($pdo, 'site_logo', $newFileName);
        }
    }

    header("Location: settings.php?saved=1");
    exit;

} catch (Exception $e) {
    header("Location: settings.php?error=1");
    exit;
}
