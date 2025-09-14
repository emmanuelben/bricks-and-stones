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
        <h1 class="heading" data-aos="fade-up">Our Services</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Our Services</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container">
    <div class="row text-left mb-5">
      <div class="col-12">
        <h2 class="font-weight-bold heading text-primary mb-4" data-aos="fade-up">Our Comprehensive Services</h2>
      </div>
    </div>
    
    <!-- Service 1: Property Sales & Marketing -->
    <div class="row mb-5">
      <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="d-flex feature-h" id="property-sales-marketing">
          <span class="wrap-icon me-3">
            <span class="icon-briefcase"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">1. Property Sales & Marketing</h3>
            <ul class="text-black-50">
              <li>Marketing and selling premium residential and commercial properties</li>
              <li>Leveraging both online and offline channels to connect buyers with the right properties</li>
            </ul>
          </div>
        </div>
      </div>
      
      <!-- Service 2: Property Leasing -->
      <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="d-flex feature-h" id="property-leasing">
          <span class="wrap-icon me-3">
            <span class="icon-key"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">2. Property Leasing</h3>
            <ul class="text-black-50">
              <li>Short-term and long-term rental solutions for individuals, families, and corporate clients</li>
              <li>Tenant sourcing, screening, and contract management</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Service 3: Property Management -->
    <div class="row mb-5">
      <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="d-flex feature-h" id="property-management">
          <span class="wrap-icon me-3">
            <span class="icon-home2"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">3. Property Management</h3>
            <ul class="text-black-50">
              <li>Comprehensive management services, including rent collection, maintenance, and tenant relations</li>
              <li>Regular property inspections to ensure asset value is preserved</li>
              <li>Airbnb/Shortlet Management</li>
            </ul>
          </div>
        </div>
      </div>
      
      <!-- Service 4: Real Estate Development Consultancy -->
      <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="400">
        <div class="d-flex feature-h" id="development-consultancy">
          <span class="wrap-icon me-3">
            <span class="icon-map"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">4. Real Estate Development Consultancy</h3>
            <ul class="text-black-50">
              <li>Consult for developers and builders on the Design, construction, and delivery of high-quality developments</li>
              <li>Collaboration with trusted architects, builders, and engineers for superior project delivery</li>
              <li>Sourcing of Land for JV and linking of developers to landowners</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="section bg-light">
  <div class="container">
    <div class="row mb-5">
      <!-- Service 5: Investment Advisory -->
      <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="d-flex feature-h" id="investment-advisory">
          <span class="wrap-icon me-3">
            <span class="icon-person"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">5. Investment Advisory</h3>
            <ul class="text-black-50">
              <li>Guiding clients on profitable real estate investment opportunities</li>
              <li>Offering market insights, trend analysis, and ROI projections</li>
            </ul>
          </div>
        </div>
      </div>
      
      <!-- Service 6: Facility Management -->
      <div class="col-lg-6 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="d-flex feature-h" id="facility-management">
          <span class="wrap-icon me-3">
            <span class="icon-briefcase"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">6. Facility Management</h3>
            <ul class="text-black-50">
              <li>Day-to-day running of residential and commercial buildings</li>
              <li>Utility management, repairs, security coordination, and service charge administration</li>
            </ul>
          </div>
        </div>
      </div>
    </div>
    
    <!-- Service 7: Property Valuation & Consultancy -->
    <div class="row">
      <div class="col-lg-8 mx-auto" data-aos="fade-up" data-aos-delay="300">
        <div class="d-flex feature-h" id="property-valuation">
          <span class="wrap-icon me-3">
            <span class="icon-key"></span>
          </span>
          <div class="feature-text">
            <h3 class="heading">7. Property Valuation & Consultancy</h3>
            <ul class="text-black-50">
              <li>Accurate property valuation for sales, insurance, mortgage, and investment purposes</li>
              <li>Advisory on property laws, regulatory compliance, and acquisition processes</li>
            </ul>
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