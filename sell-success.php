<?php
session_start();

// Retrieve and clear success data
$submission = $_SESSION['submission_success'] ?? null;
unset($_SESSION['submission_success']);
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
        <h1 class="heading text-white" data-aos="fade-up">Thank You!</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Success</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container">
    <div class="row justify-content-center text-center">
      <div class="col-lg-8">
        <?php if ($submission): ?>
          <h2 class="text-success mb-4">Thanks, <?= htmlspecialchars($submission['name']) ?>!</h2>
          <p class="mb-3">Your property <strong><?= htmlspecialchars($submission['title']) ?></strong> has been submitted and is pending review.</p>
          <p class="mb-4">Our team will contact you shortly to confirm the listing and complete any required verification.</p>
        <?php else: ?>
          <h2 class="text-warning mb-4">Submission Confirmed</h2>
          <p class="mb-4">Your property submission was successful. You may now return to the homepage.</p>
        <?php endif; ?>
        <a href="index.php" class="btn btn-primary">Back to Home</a>
      </div>
    </div>
  </div>
</div>

<?php include('inc/sections/inc_footer.php') ?>

<div id="overlayer"></div>
<div class="loader">
  <div class="spinner-border" role="status">
    <span class="visually-hidden">Loading...</span>
  </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/aos.js"></script>
<script src="js/navbar.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
