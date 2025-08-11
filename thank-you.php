<?php
// thank-you.php
?>
<!DOCTYPE html>
<html lang="en">
<?php include('inc/sections/inc_header.php'); ?>
<body>

<?php include('inc/sections/inc_mobile_menu.php'); ?>
<?php include('inc/sections/inc_navbar.php'); ?>

<div class="hero page-inner overlay" style="background-image: url('images/hero_bg_1.jpg')">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-9 text-center mt-5">
        <h1 class="heading" data-aos="fade-up">Thank You</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Thank You</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container text-center" data-aos="fade-up">
    <h2 class="mb-4">Your message has been sent successfully!</h2>
    <p class="mb-5">We have received your enquiry and will get back to you as soon as possible.</p>
    <a href="buy-property.php" class="btn btn-primary">Browse More Properties</a>
  </div>
</div>

<?php include('inc/sections/inc_footer.php'); ?>

<div id="overlayer"></div>
<div class="loader">
  <div class="spinner-border" role="status">
    <span class="visually-hidden">Loading...</span>
  </div>
</div>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/tiny-slider.js"></script>
<script src="js/aos.js"></script>
<script src="js/navbar.js"></script>
<script src="js/counter.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
