<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (empty($_SESSION['admin_logged_in']) || empty($_SESSION['user_role'])) {
    header("Location: login.php");
    exit;
}
