<?php
require_once 'cms/includes/db.php';
require_once 'cms/includes/settings_helper.php';
$siteLogo = get_setting($pdo, 'site_logo', '');
$faviconPath = $siteLogo ? 'cms/uploads/settings/' . $siteLogo : 'favicon.png';
?>
  <head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta name="author" content="Untree.co" />
    <link rel="shortcut icon" href="<?= htmlspecialchars($faviconPath) ?>" />

    <meta name="description" content="" />
    <meta name="keywords" content="bootstrap, bootstrap5" />

    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Work+Sans:wght@400;500;600;700&display=swap"
      rel="stylesheet"
    />

    <link rel="stylesheet" href="fonts/icomoon/style.css" />
    <link rel="stylesheet" href="fonts/flaticon/font/flaticon.css" />

    <link rel="stylesheet" href="css/tiny-slider.css" />
    <link rel="stylesheet" href="css/aos.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="stylesheet" href="css/brand-colors.css" />

    <title>
      <?= htmlspecialchars(get_setting($pdo, 'site_name', 'Bricks and Tower Realty')) ?>
    </title>
  </head>