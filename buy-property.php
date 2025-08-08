<?php
require_once 'cms/includes/db.php';

// Pagination setup
$perPage = 6;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$start = ($page - 1) * $perPage;

// Filter inputs
$city = $_GET['city'] ?? '';
$maxPrice = $_GET['max_price'] ?? '';
$bedrooms = $_GET['bedrooms'] ?? '';

// Build dynamic WHERE clause
$where = [];
$params = [];

if (!empty($city)) {
    $where[] = "city LIKE :city";
    $params[':city'] = "%$city%";
}
if (!empty($maxPrice)) {
    $where[] = "price <= :max_price";
    $params[':max_price'] = $maxPrice;
}
if (!empty($bedrooms)) {
    $where[] = "bedrooms = :bedrooms";
    $params[':bedrooms'] = $bedrooms;
}

$where[] = "status = 'for sale'";
$whereClause = "WHERE " . implode(' AND ', $where);

// Count total for pagination
$countStmt = $pdo->prepare("SELECT COUNT(*) FROM properties $whereClause");
$countStmt->execute($params);
$totalProperties = $countStmt->fetchColumn();
$totalPages = ceil($totalProperties / $perPage);

// Fetch properties with filters and pagination
$sql = "SELECT * FROM properties $whereClause ORDER BY created_at DESC LIMIT :start, :perPage";
$stmt = $pdo->prepare($sql);
foreach ($params as $key => $value) {
    $stmt->bindValue($key, $value);
}
$stmt->bindValue(':start', $start, PDO::PARAM_INT);
$stmt->bindValue(':perPage', $perPage, PDO::PARAM_INT);
$stmt->execute();
$properties = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<?php include('inc/sections/inc_header.php') ?>
<body>

<?php include('inc/sections/inc_mobile_menu.php') ?>
<?php include('inc/sections/inc_navbar.php') ?>

<div class="hero page-inner overlay" style="background-image: url('images/hero_bg_1.jpg')">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-9 text-center mt-5">
        <h1 class="heading" data-aos="fade-up">Properties</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Properties</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="section section-properties">
  <div class="container">

    <!-- Property Filter Form -->
    <form method="GET" class="row g-3 mb-5">
      <div class="col-md-4">
        <input type="text" name="city" class="form-control" placeholder="City" value="<?= htmlspecialchars($city) ?>">
      </div>
      <div class="col-md-4">
        <input type="number" name="max_price" class="form-control" placeholder="Max Price" value="<?= htmlspecialchars($maxPrice) ?>">
      </div>
      <div class="col-md-4">
        <select name="bedrooms" class="form-select">
          <option value="">Any Bedrooms</option>
          <?php for ($i = 1; $i <= 6; $i++): ?>
            <option value="<?= $i ?>" <?= $bedrooms == $i ? 'selected' : '' ?>><?= $i ?> Bedroom<?= $i > 1 ? 's' : '' ?></option>
          <?php endfor; ?>
        </select>
      </div>
      <div class="col-12 text-end">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="buy-property.php" class="btn btn-outline-secondary">Reset</a>
      </div>
    </form>

    <!-- Property Listings -->
    <div class="row gy-4 gx-4">
      <?php if (count($properties) > 0): ?>
        <?php foreach ($properties as $property): ?>
          <?php
            // ✅ Fetch the first image from property_images table
            $imgStmt = $pdo->prepare("SELECT image_path FROM property_images WHERE property_id = ? LIMIT 1");
            $imgStmt->execute([$property['id']]);
            $firstImage = $imgStmt->fetchColumn();

            if ($firstImage) {
                $imagePath = (strpos($firstImage, 'uploads/') === 0) ? 'cms/' . $firstImage : 'cms/uploads/' . $firstImage;
            } else {
                $imagePath = 'cms/assets/placeholders.png';
            }
          ?>
          <div class="col-xs-12 col-sm-6 col-md-6 col-lg-4">
            <div class="property-item h-100 shadow-sm border rounded overflow-hidden p-2 bg-white">
              <a href="single-property.php?id=<?= $property['id'] ?>" class="img">
                <img src="<?= htmlspecialchars($imagePath) ?>" class="img-fluid" />
              </a>
              <div class="property-content">
                <div class="price mb-2"><span>₦<?= number_format($property['price']) ?></span></div>
                <div>
                  <span class="d-block mb-2 text-black-50"><?= htmlspecialchars($property['address']) ?></span>
                  <span class="city d-block mb-3"><?= htmlspecialchars($property['city']) ?></span>
                  <div class="specs d-flex mb-4">
                    <span class="d-block d-flex align-items-center me-3">
                      <span class="icon-bed me-2"></span><span class="caption"><?= $property['bedrooms'] ?> beds</span>
                    </span>
                    <span class="d-block d-flex align-items-center">
                      <span class="icon-bath me-2"></span><span class="caption"><?= $property['bathrooms'] ?> baths</span>
                    </span>
                  </div>
                  <a href="single-property.php?id=<?= $property['id'] ?>" class="btn btn-primary py-2 px-3">See details</a>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <div class="col-12 text-center py-5">
          <h4 class="text-muted">No properties found matching your criteria.</h4>
        </div>
      <?php endif; ?>
    </div>

    <!-- Pagination -->
    <?php if ($totalPages > 1): ?>
      <div class="row align-items-center py-5">
        <div class="col-lg-12 text-center">
          <div class="custom-pagination">
            <?php for ($i = 1; $i <= $totalPages; $i++): ?>
              <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>" class="<?= $i == $page ? 'active' : '' ?>"><?= $i ?></a>
            <?php endfor; ?>
          </div>
        </div>
      </div>
    <?php endif; ?>

  </div>
</div>

<?php include('inc/sections/inc_footer.php') ?>

<div id="overlayer"></div>
<div class="loader"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/tiny-slider.js"></script>
<script src="js/aos.js"></script>
<script src="js/navbar.js"></script>
<script src="js/counter.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
