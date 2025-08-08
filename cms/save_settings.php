<?php
require_once 'includes/db.php';
require_once 'auth.php';

// Save a setting key-value pair
function save_setting($pdo, $key, $value) {
    $stmt = $pdo->prepare("INSERT INTO settings (`key`, `value`) VALUES (?, ?)
        ON DUPLICATE KEY UPDATE value = VALUES(value)");
    return $stmt->execute([$key, $value]);
}

// Get a setting
function get_setting($pdo, $key, $default = '') {
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = ?");
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value !== false ? $value : $default;
}

try {
    if (empty($_POST['site_name']) || empty($_POST['admin_email'])) {
        header("Location: settings.php?error=missing");
        exit;
    }

    // Gather posted data
    $siteName    = $_POST['site_name'];
    $adminEmail  = $_POST['admin_email'];
    $footerText  = $_POST['footer_text'] ?? '';
    $facebook    = $_POST['facebook'] ?? '';
    $twitter     = $_POST['twitter'] ?? '';
    $instagram   = $_POST['instagram'] ?? '';
    $maintenance = isset($_POST['maintenance_mode']) ? '1' : '0';

    $agentPhone  = $_POST['agent_phone'] ?? ''; // NEW

    // Save text settings
    save_setting($pdo, 'site_name', $siteName);
    save_setting($pdo, 'admin_email', $adminEmail);
    save_setting($pdo, 'footer_text', $footerText);
    save_setting($pdo, 'facebook', $facebook);
    save_setting($pdo, 'twitter', $twitter);
    save_setting($pdo, 'instagram', $instagram);
    save_setting($pdo, 'maintenance_mode', $maintenance);
    save_setting($pdo, 'agent_phone', $agentPhone); // NEW

    // Handle logo upload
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

        // Delete old logo if exists
        $oldLogo = get_setting($pdo, 'site_logo');
        if ($oldLogo && file_exists($uploadDir . $oldLogo)) {
            unlink($uploadDir . $oldLogo);
        }

        $newFileName = 'logo_' . time() . '.' . $ext;
        $targetPath  = $uploadDir . $newFileName;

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
