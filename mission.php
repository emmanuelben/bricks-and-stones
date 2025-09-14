<?php require_once 'cms/includes/db.php'; ?>
<!DOCTYPE html>
<html lang="en">
<?php include('inc/sections/inc_header.php') ?>
<body>

<?php include('inc/sections/inc_mobile_menu.php') ?>
<?php include('inc/sections/inc_navbar.php') ?>

<div class="hero page-inner overlay" style="background-image: url('images/hero_bg_2.jpg')">
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-9 text-center mx-auto">
        <h1 class="heading" data-aos="fade-up">Mission Statement</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Mission</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container">
    <div class="row justify-content-center text-center mb-5">
      <div class="col-lg-8">
        <h2 class="font-weight-bold heading text-primary mb-4" data-aos="fade-up">Our Mission</h2>
        <p class="text-black-50" data-aos="fade-up" data-aos-delay="100">
          To transform communities through innovative real estate development, creating sustainable living and working spaces that enhance quality of life while delivering exceptional value to our stakeholders.
        </p>
      </div>
    </div>

    <div class="row mb-5">
      <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-1 border">
          <div class="icon">
            <span class="flaticon-house-3" style="font-size: 3rem;"></span>
          </div>
          <div class="feature-1-content">
            <h2>Vision</h2>
            <p>To be the leading real estate development company in Nigeria, recognized for excellence, innovation, and sustainable community development.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-1 border">
          <div class="icon">
            <span class="flaticon-house-1" style="font-size: 3rem;"></span>
          </div>
          <div class="feature-1-content">
            <h2>Values</h2>
            <p>Integrity, Excellence, Innovation, Sustainability, and Customer-centricity guide every decision we make and every project we undertake.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="row">
      <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-key"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Quality Assurance</h3>
            <p class="text-black-50">Delivering superior construction quality and attention to detail in every project.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-person"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Customer Focus</h3>
            <p class="text-black-50">Putting our clients' needs first and exceeding their expectations consistently.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="d-flex feature-h">
          <span class="wrap-icon me-3">
            <span class="icon-map"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Sustainable Development</h3>
            <p class="text-black-50">Creating environmentally responsible developments for future generations.</p>
          </div>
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