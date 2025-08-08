<?php
require_once 'cms/includes/db.php';

// Function to get settings from DB
function get_setting($pdo, $key, $default = '') {
    $stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = ?");
    $stmt->execute([$key]);
    $value = $stmt->fetchColumn();
    return $value !== false ? $value : $default;
}

// Get logo and site name from settings
$siteLogo = get_setting($pdo, 'site_logo', '');
$siteName = get_setting($pdo, 'site_name', 'Property');

// Absolute path for logo if available
$logoPath = $siteLogo ? '/property/cms/uploads/settings/' . $siteLogo : '';
?>

<nav class="site-nav">
  <div class="container">
    <div class="menu-bg-wrap">
      <div class="site-navigation">
        
        <!-- Dynamic Logo -->
        <a href="index.php" class="logo m-0 float-start">
          <?php if ($siteLogo): ?>
            <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo" style="height: 40px;">
          <?php else: ?>
            <?= htmlspecialchars($siteName) ?>
          <?php endif; ?>
        </a>

        <ul class="js-clone-nav d-none d-lg-inline-block text-start site-menu float-end">
          <li class="active"><a href="index.php">Home</a></li>
          <li class="has-children">
            <a href="#">Properties</a>
            <ul class="dropdown">
              <li><a href="buy-property.php">Buy Property</a></li>
              <li><a href="sell-property.php">Sell Property</a></li>
            </ul>
          </li>
          <li><a href="services.php">Services</a></li>
          <li><a href="about.php">About</a></li>
          <li><a href="contact.php">Contact Us</a></li>
        </ul>

        <!-- Mobile Hamburger -->
        <a href="#" class="burger light me-auto float-end mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none">
          <span></span>
        </a>

      </div>
    </div>
  </div>
</nav>
