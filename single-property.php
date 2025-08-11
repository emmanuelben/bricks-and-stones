<?php
require_once 'cms/includes/db.php';

$property_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Fetch main property
$stmt = $pdo->prepare("SELECT * FROM properties WHERE id = ? LIMIT 1");
$stmt->execute([$property_id]);
$property = $stmt->fetch();

if (!$property) {
  http_response_code(404);
  echo "<h1>Property Not Found</h1>";
  exit;
}

// Fetch property gallery images
$galleryStmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id = ?");
$galleryStmt->execute([$property_id]);
$galleryImages = $galleryStmt->fetchAll(PDO::FETCH_COLUMN);

// Handle featured image
if (!empty($galleryImages)) {
    $firstImage = $galleryImages[0];
    $featuredImage = (strpos($firstImage, 'uploads/') === 0) ? 'cms/' . $firstImage : 'cms/uploads/' . $firstImage;
} else {
    $featuredImage = 'cms/assets/placeholders.png';
}

// Fetch admin WhatsApp number from settings table
$stmt = $pdo->prepare("SELECT value FROM settings WHERE `key` = 'admin_whatsapp'");
$stmt->execute();
$whatsappNumber = $stmt->fetchColumn();

// Dynamically get base URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? "https://" : "http://";
$host = $_SERVER['HTTP_HOST'];
$scriptDir = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . '/';
$siteUrl = $protocol . $host . $scriptDir;

// Full URL to property page
$propertyUrl = $siteUrl . "single-property.php?id=" . $property_id;

// Build WhatsApp message
$message = "Hello, I'm interested in this property: '" . $property['title'] . "' located at " . $property['address'] . ", " . $property['city'] . ". Price: ₦" . number_format($property['price']) . ". More details here: " . $propertyUrl;
$messageEncoded = urlencode($message);

// Clean WhatsApp number & build WhatsApp URL
$whatsappClean = preg_replace('/\D+/', '', $whatsappNumber);
$whatsappURL = "https://wa.me/" . $whatsappClean . "?text=" . $messageEncoded;
?>
<!DOCTYPE html>
<html lang="en">
<head>
<?php include('inc/sections/inc_header.php') ?>

<!-- Open Graph meta tags -->
<meta property="og:title" content="<?= htmlspecialchars($property['title']) ?>" />
<meta property="og:description" content="<?= htmlspecialchars(substr($property['description'], 0, 150)) ?>" />
<meta property="og:image" content="<?= $siteUrl . $featuredImage ?>" />
<meta property="og:url" content="<?= $propertyUrl ?>" />
<meta property="og:type" content="website" />

<link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />

<style>
/* Modern slider dots */
.tns-nav button {
  width: 10px;
  height: 10px;
  border-radius: 50%;
  background: #ccc;
  margin: 4px;
  border: none;
  transition: background 0.3s ease;
}
.tns-nav .tns-nav-active {
  background: #007bff;
}

/* Gallery images rounded & shadow */
.property-gallery-slider img {
  border-radius: 8px;
  box-shadow: 0 4px 10px rgba(0,0,0,0.08);
}
</style>
</head>
<body>

<?php include('inc/sections/inc_mobile_menu.php') ?>
<?php include('inc/sections/inc_navbar.php') ?>

<div class="hero page-inner overlay" style="background-image: url('<?= htmlspecialchars($featuredImage) ?>')">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-9 text-center mt-5">
        <h1 class="heading" data-aos="fade-up">Property Details</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page"><?= htmlspecialchars($property['title']) ?></li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container">
    <div class="row">
      <!-- Main Content -->
      <div class="col-lg-8">
        <img src="<?= htmlspecialchars($featuredImage) ?>" alt="<?= htmlspecialchars($property['title']) ?>" class="img-fluid mb-4 rounded">

        <h2 class="text-primary">₦<?= number_format($property['price']) ?></h2>
        <p class="mb-4"><?= nl2br(htmlspecialchars($property['description'])) ?></p>

        <!-- Gallery Section -->
        <?php if (count($galleryImages) > 1): ?>
          <h3 class="h5 mt-5 mb-3">Gallery</h3>
          <div class="property-gallery-slider mb-5">
            <?php foreach ($galleryImages as $img): ?>
              <?php
                $imgPath = (strpos($img, 'uploads/') === 0) ? 'cms/' . $img : 'cms/uploads/' . $img;
              ?>
              <div>
                <a href="<?= htmlspecialchars($imgPath) ?>" class="glightbox" data-gallery="property">
                  <img src="<?= htmlspecialchars($imgPath) ?>" class="img-fluid" alt="Gallery Image">
                </a>
              </div>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>

      <!-- Sidebar -->
      <div class="col-lg-4">
        <div class="bg-light p-4 mb-4 rounded">
          <h3 class="h5 text-black mb-3">Property Info</h3>
          <ul class="list-unstyled">
            <li><strong>Location:</strong> <?= htmlspecialchars($property['address']) ?>, <?= htmlspecialchars($property['city']) ?>, <?= htmlspecialchars($property['state']) ?></li>
            <li><strong>Bedrooms:</strong> <?= (int)$property['bedrooms'] ?></li>
            <li><strong>Bathrooms:</strong> <?= (int)$property['bathrooms'] ?></li>
            <li><strong>Size:</strong> <?= (int)$property['size'] ?> sq ft</li>
            <li><strong>Type:</strong> <?= htmlspecialchars($property['type']) ?></li>
            <li><strong>Status:</strong> <?= htmlspecialchars($property['status']) ?></li>
          </ul>
        </div>

        <div class="bg-light p-5 rounded">
          <h3 class="h5 text-black mb-2">Contact Agent</h3>
          <p>Call us or leave your details to schedule a tour.</p>

          <?php if ($whatsappNumber): ?>
            <a href="<?= htmlspecialchars($whatsappURL) ?>" target="_blank" class="btn btn-success mb-2" style="background-color:#25D366; border:none;">
              <i class="fab fa-whatsapp"></i> WhatsApp Agent
            </a>
          <?php else: ?>
            <p><em>WhatsApp contact not available.</em></p>
          <?php endif; ?>

          <a href="contact.php?property_id=<?= $property_id ?>" class="btn btn-primary">Contact</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('inc/sections/inc_footer.php') ?>

<div id="overlayer"></div>
<div class="loader">
  <div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/tiny-slider.js"></script>
<script src="js/aos.js"></script>
<script src="js/navbar.js"></script>
<script src="js/counter.js"></script>
<script src="js/custom.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<script>
  const slider = tns({
    container: ".property-gallery-slider",
    items: 1,
    slideBy: "page",
    autoplay: true,
    autoplayButtonOutput: false,
    mouseDrag: true,
    controls: false, // no arrows
    nav: true,
    navPosition: "bottom",
    gutter: 15,
    animateIn: "fade",
    animateOut: "fade",
    speed: 600,
    responsive: {
      640: { items: 1 },
      768: { items: 2 },
      992: { items: 3 }
    }
  });

  GLightbox({
    selector: ".glightbox",
    touchNavigation: true,
    loop: true,
    zoomable: true
  });
</script>
</body>
</html>
