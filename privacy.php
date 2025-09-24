<?php require_once 'cms/includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<?php include('inc/sections/inc_header.php') ?>
<body>

<?php include('inc/sections/inc_mobile_menu.php') ?>
<?php include('inc/sections/inc_navbar.php') ?>

<div class="hero page-inner overlay" style="background-image: url('images/hero_bg_1.jpg')">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-9 text-center mx-auto">
        <h1 class="heading" data-aos="fade-up">Privacy Policy</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Privacy Policy</li>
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
        <div class="mb-3">
          <h3 class="text-primary mb-2">Information We Collect</h3>
          <p>We collect information you provide directly to us, such as when you create an account, make inquiries about properties, or contact us for support.</p>
          <ul>
            <li>Personal identification information (Name, email, phone number)</li>
            <li>Property preferences and search history</li>
            <li>Communication records and feedback</li>
          </ul>
        </div>

        <div class="mb-3">
          <h3 class="text-primary mb-2">How We Use Your Information</h3>
          <p>Your information helps us provide better services:</p>
          <ul>
            <li>Process property inquiries and transactions</li>
            <li>Send relevant property updates and notifications</li>
            <li>Improve our services and user experience</li>
            <li>Comply with legal obligations</li>
          </ul>
        </div>

        <div class="mb-3">
          <h3 class="text-primary mb-2">Information Sharing</h3>
          <p>We do not sell, trade, or rent your personal information to third parties. We may share information only in these circumstances:</p>
          <ul>
            <li>With your explicit consent</li>
            <li>To comply with legal requirements</li>
            <li>To protect our rights and property</li>
          </ul>
        </div>

        <div class="mb-3">
          <h3 class="text-primary mb-2">Data Security</h3>
          <p>We implement appropriate security measures to protect your personal information against unauthorized access, alteration, disclosure, or destruction.</p>
        </div>

        <div class="mb-3">
          <h3 class="text-primary mb-2">Your Rights</h3>
          <p>You have the right to:</p>
          <ul>
            <li>Access your personal information</li>
            <li>Correct inaccurate information</li>
            <li>Request deletion of your information</li>
            <li>Opt-out of marketing communications</li>
          </ul>
        </div>

        <div class="mb-3">
          <h3 class="text-primary mb-2">Contact Us</h3>
          <p>If you have questions about this Privacy Policy, please contact us through our official channels.</p>
        </div>

        <div class="alert alert-info">
          <strong>Last Updated:</strong> <?= date('F Y') ?><br>
          <strong>Effective Date:</strong> This policy is effective immediately upon posting.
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