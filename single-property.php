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
?>

<!DOCTYPE html>
<html lang="en">
<?php include('inc/sections/inc_header.php') ?>
<body>

<?php include('inc/sections/inc_mobile_menu.php') ?>
<?php include('inc/sections/inc_navbar.php') ?>

<!-- Hero section -->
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

<!-- Property Content -->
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
                  <img src="<?= htmlspecialchars($imgPath) ?>" class="img-fluid rounded" alt="Gallery Image">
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

        <div class="bg-light p-4 rounded">
          <h3 class="h5 text-black mb-3">Contact Agent</h3>
          <p>Call us or leave your details to schedule a tour.</p>
          <a href="contact.php" class="btn btn-primary">Contact</a>
        </div>
      </div>
    </div>
  </div>
</div>

<?php include('inc/sections/inc_footer.php') ?>

<!-- Overlays -->
<div id="overlayer"></div>
<div class="loader">
  <div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div>
</div>

<!-- Scripts -->
<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/tiny-slider.js"></script>
<script src="js/aos.js"></script>
<script src="js/navbar.js"></script>
<script src="js/counter.js"></script>
<script src="js/custom.js"></script>
<script src="https://cdn.jsdelivr.net/npm/glightbox/dist/js/glightbox.min.js"></script>

<!-- GLightbox & TinySlider Init -->
<script>
  const slider = tns({
    container: ".property-gallery-slider",
    items: 1,
    slideBy: "page",
    autoplay: true,
    mouseDrag: true,
    controls: true,
    nav: true,
    gutter: 10,
    responsive: {
      640: { items: 1 },
      768: { items: 2 },
      992: { items: 3 }
    }
  });

  const lightbox = GLightbox({ selector: ".glightbox" });
</script>

<!-- Lightbox CSS -->
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/glightbox/dist/css/glightbox.min.css" />
</body>
</html>
