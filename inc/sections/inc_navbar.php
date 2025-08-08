<?php
require_once 'cms/includes/db.php';

function get_setting($pdo, $key, $default = '') {
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = ?");
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value !== false ? $value : $default;
}

$siteLogo = get_setting($pdo, 'site_logo', '');
$logoPath = $siteLogo ? 'cms/uploads/settings/' . $siteLogo : '';
$siteName = get_setting($pdo, 'site_name', 'Property');
?>

<!-- ✅ Floating, transparent navbar -->
<nav class="navbar fixed-top w-100 py-3" style="background: transparent; z-index: 999;">
  <div class="container d-flex justify-content-between align-items-center">

    <!-- Dynamic Logo -->
    <a href="index.php" class="navbar-brand d-flex align-items-center">
      <?php if ($siteLogo): ?>
        <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo" style="height: 40px;">
      <?php else: ?>
        <span class="text-white fw-bold fs-4"><?= htmlspecialchars($siteName) ?></span>
      <?php endif; ?>
    </a>

    <!-- Main Menu -->
    <ul class="nav d-none d-lg-flex gap-4 align-items-center mb-0">
      <li class="nav-item"><a class="nav-link text-white" href="index.php">Home</a></li>
      <li class="nav-item dropdown">
        <a href="#" class="nav-link dropdown-toggle text-white" data-bs-toggle="dropdown">Properties</a>
        <ul class="dropdown-menu">
          <li><a class="dropdown-item" href="buy-property.php">Buy Property</a></li>
          <li><a class="dropdown-item" href="sell-property.php">Sell Property</a></li>
        </ul>
      </li>
      <li class="nav-item"><a class="nav-link text-white" href="services.php">Services</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="about.php">About</a></li>
      <li class="nav-item"><a class="nav-link text-white" href="contact.php">Contact Us</a></li>
    </ul>

    <!-- Mobile Burger -->
    <button class="navbar-toggler d-lg-none text-white border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mobileMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

  </div>

  <!-- Mobile Menu -->
  <div class="collapse" id="mobileMenu">
    <ul class="nav flex-column text-center bg-dark py-3">
      <li><a href="index.php" class="nav-link text-white">Home</a></li>
      <li><a href="buy-property.php" class="nav-link text-white">Buy Property</a></li>
      <li><a href="sell-property.php" class="nav-link text-white">Sell Property</a></li>
      <li><a href="services.php" class="nav-link text-white">Services</a></li>
      <li><a href="about.php" class="nav-link text-white">About</a></li>
      <li><a href="contact.php" class="nav-link text-white">Contact Us</a></li>
    </ul>
  </div>
</nav>
