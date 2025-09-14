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
        <h1 class="heading" data-aos="fade-up">Captive Development</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Captive</li>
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
        <h2 class="font-weight-bold heading text-primary mb-4" data-aos="fade-up">Captive Real Estate Development</h2>
        <p class="text-black-50" data-aos="fade-up" data-aos-delay="100">
          Our captive development program offers exclusive opportunities for investors to participate in premium real estate projects with guaranteed returns and strategic partnerships.
        </p>
      </div>
    </div>

    <div class="row mb-5">
      <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="img-about dots">
          <img src="images/hero_bg_1.jpg" alt="Captive Development" class="img-fluid" />
        </div>
      </div>
      <div class="col-lg-6">
        <div class="d-flex feature-h mb-4" data-aos="fade-up" data-aos-delay="300">
          <span class="wrap-icon me-3">
            <span class="icon-briefcase"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Exclusive Investment Opportunities</h3>
            <p class="text-black-50">Access to premium development projects with pre-negotiated terms and guaranteed investment returns.</p>
          </div>
        </div>

        <div class="d-flex feature-h mb-4" data-aos="fade-up" data-aos-delay="400">
          <span class="wrap-icon me-3">
            <span class="icon-key"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Strategic Partnerships</h3>
            <p class="text-black-50">Long-term partnerships with institutional investors and corporate clients for large-scale developments.</p>
          </div>
        </div>

        <div class="d-flex feature-h mb-4" data-aos="fade-up" data-aos-delay="500">
          <span class="wrap-icon me-3">
            <span class="icon-map"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">Custom Development Solutions</h3>
            <p class="text-black-50">Tailored development programs designed to meet specific investor requirements and market demands.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="section bg-light">
  <div class="container">
    <div class="row text-center mb-5">
      <div class="col-12">
        <h2 class="font-weight-bold heading text-primary mb-4" data-aos="fade-up">Program Benefits</h2>
      </div>
    </div>
    <div class="row">
      <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="feature-1 border">
          <div class="icon">
            <span class="icon-person"></span>
          </div>
          <div class="feature-1-content">
            <h2>Dedicated Support</h2>
            <p>Dedicated project managers and support teams for each captive development project.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="feature-1 border">
          <div class="icon">
            <span class="icon-home2"></span>
          </div>
          <div class="feature-1-content">
            <h2>Quality Assurance</h2>
            <p>Rigorous quality control and project monitoring throughout the development lifecycle.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="feature-1 border">
          <div class="icon">
            <span class="icon-briefcase"></span>
          </div>
          <div class="feature-1-content">
            <h2>Flexible Terms</h2>
            <p>Customizable investment terms and exit strategies tailored to investor preferences.</p>
          </div>
        </div>
      </div>
    </div>

    <div class="row mt-5">
      <div class="col-12 text-center">
        <h3 class="text-primary mb-3">Interested in Captive Development?</h3>
        <p class="mb-4">Contact our investment team to explore exclusive opportunities.</p>
        <a href="contact.php" class="btn btn-primary py-3 px-4">Get Started</a>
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