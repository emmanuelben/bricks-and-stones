<?php
require_once 'cms/includes/db.php';

// Fetch latest 8 properties
$stmt = $pdo->query("SELECT * FROM properties ORDER BY created_at DESC LIMIT 8");
$properties = $stmt->fetchAll();
?>

<div class="section">
  <div class="container">
    <div class="row mb-5 align-items-center">
      <div class="col-lg-6">
        <h2 class="font-weight-bold text-primary heading">Popular Properties</h2>
      </div>
      <div class="col-lg-6 text-lg-end">
        <p>
          <a href="buy-property.php" class="btn btn-primary text-white py-3 px-4">
            View all properties
          </a>
        </p>
      </div>
    </div>

    <div class="row">
      <div class="col-12">
        <div class="property-slider-wrap">
          <div class="property-slider">

            <?php foreach ($properties as $property): ?>
              <?php
                $imageFile = "cms/" . $property['featured_image'];
                $imagePath = (!empty($property['featured_image']) && file_exists($imageFile))
                  ? htmlspecialchars($imageFile)
                  : "cms/assets/placeholders.png";
              ?>
              <div class="property-item">
                <a href="property-single.php?id=<?= $property['id'] ?>" class="img">
                  <img src="<?= $imagePath ?>" alt="<?= htmlspecialchars($property['title']) ?>" class="img-fluid" />
                </a>

                <div class="property-content">
                  <div class="price mb-2">
                    <span>₦<?= number_format($property['price']) ?></span>
                  </div>
                  <div>
                    <span class="d-block mb-2 text-black-50">
                      <?= htmlspecialchars($property['address']) ?>
                    </span>
                    <span class="city d-block mb-3">
                      <?= htmlspecialchars($property['city']) ?>
                    </span>

                    <div class="specs d-flex mb-4">
                      <span class="d-block d-flex align-items-center me-3">
                        <span class="icon-bed me-2"></span>
                        <span class="caption"><?= (int)$property['bedrooms'] ?> beds</span>
                      </span>
                      <span class="d-block d-flex align-items-center">
                        <span class="icon-bath me-2"></span>
                        <span class="caption"><?= (int)$property['bathrooms'] ?> baths</span>
                      </span>
                    </div>

                    <a href="property-single.php?id=<?= $property['id'] ?>" class="btn btn-primary py-2 px-3">
                      See details
                    </a>
                  </div>
                </div>
              </div>
            <?php endforeach; ?>

          </div>

          <div id="property-nav" class="controls" tabindex="0" aria-label="Carousel Navigation">
            <span class="prev" data-controls="prev" aria-controls="property" tabindex="-1">Prev</span>
            <span class="next" data-controls="next" aria-controls="property" tabindex="-1">Next</span>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
