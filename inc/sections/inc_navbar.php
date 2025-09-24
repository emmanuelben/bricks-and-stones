<?php
require_once 'cms/includes/db.php';
require_once 'cms/includes/settings_helper.php';

// Get logo and site name from settings
$siteLogo = get_setting($pdo, 'site_logo', '');
$siteName = get_setting($pdo, 'site_name', 'Property');

// Path for logo on live hosting
$logoPath = $siteLogo ? 'cms/uploads/settings/' . $siteLogo : '';
?>



<nav class="site-nav" id="desktop-navbar" style="margin-top: -20px;">
<style>
@media (max-width: 768px) {
  .site-nav {
    margin-top: -30px !important;
    padding-top: 10px;
  }
}
</style>
  <div class="container">
    <div class="">
      <div class="site-navigation">
        
        <!-- Dynamic Logo -->
        <a href="index.php" class="logo m-0 float-start">
          <?php if ($siteLogo): ?>
            <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo" style="height: 200px; max-width: 400px; filter: contrast(1.5) saturate(1.3) brightness(1.1) drop-shadow(0 4px 8px rgba(0, 0, 0, 0.2));">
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
        <a href="#" class="burger light ms-auto mt-1 site-menu-toggle js-menu-toggle d-inline-block d-lg-none">
          <span></span>
        </a>

      </div>
    </div>
  </div>
</nav>
