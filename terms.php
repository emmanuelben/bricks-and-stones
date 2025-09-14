<?php require_once 'cms/includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<?php include('inc/sections/inc_header.php') ?>
<body>

<?php include('inc/sections/inc_mobile_menu.php') ?>
<?php include('inc/sections/inc_navbar.php') ?>

<div class="hero page-inner overlay" style="background-image: url('images/hero_bg_3.jpg')">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-9 text-center mx-auto">
        <h1 class="heading" data-aos="fade-up">Terms & Conditions</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Terms & Conditions</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8 mx-auto">
        <div class="mb-5">
          <h3 class="text-primary mb-3">1. Acceptance of Terms</h3>
          <p>By accessing and using Bricks and Stones services, you accept and agree to be bound by the terms and provision of this agreement.</p>
        </div>

        <div class="mb-5">
          <h3 class="text-primary mb-3">2. Property Transactions</h3>
          <p>All property transactions are subject to verification and approval. Prices are subject to change without notice. A deposit may be required to secure property reservations.</p>
        </div>

        <div class="mb-5">
          <h3 class="text-primary mb-3">3. Payment Terms</h3>
          <p>Payment schedules and methods will be clearly outlined in individual property agreements. Late payments may incur additional charges as specified in the purchase agreement.</p>
        </div>

        <div class="mb-5">
          <h3 class="text-primary mb-3">4. Property Information</h3>
          <p>While we strive for accuracy, property information is subject to errors and omissions. Buyers are encouraged to conduct independent verification of all property details.</p>
        </div>

        <div class="mb-5">
          <h3 class="text-primary mb-3">5. Limitation of Liability</h3>
          <p>Bricks and Stones shall not be liable for any indirect, incidental, special, or consequential damages arising from the use of our services or properties.</p>
        </div>

        <div class="mb-5">
          <h3 class="text-primary mb-3">6. Governing Law</h3>
          <p>These terms shall be governed by and construed in accordance with the laws of the Federal Republic of Nigeria.</p>
        </div>

        <div class="mb-5">
          <h3 class="text-primary mb-3">7. Contact Information</h3>
          <p>For questions regarding these terms, please contact us through our official channels provided on the contact page.</p>
        </div>

        <div class="alert alert-info">
          <strong>Last Updated:</strong> <?= date('F Y') ?><br>
          <strong>Effective Date:</strong> These terms are effective immediately upon posting.
        </div>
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
<script src="js/tiny-slider.js"></script>
<script src="js/aos.js"></script>
<script src="js/navbar.js"></script>
<script src="js/counter.js"></script>
<script src="js/custom.js"></script>
</body>
</html>