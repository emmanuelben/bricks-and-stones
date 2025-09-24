<?php
// Shared settings helper function
if (!function_exists('get_setting')) {
    function get_setting($pdo, $key, $default = '') {
        $stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = ?");
        $stmt->execute([$key]);
        $value = $stmt->fetchColumn();
        return $value !== false ? $value : $default;
    }
}
?>