<!DOCTYPE html>
<html lang="en">
<?php include('inc/sections/inc_header.php') ?>
<body>

<?php include('inc/sections/inc_mobile_menu.php') ?>
<?php include('inc/sections/inc_navbar.php') ?>

<div
  class="hero page-inner overlay"
  style="background-image: url('images/hero_bg_1.jpg')"
>
  <div class="container">
    <div class="row justify-content-center align-items-center">
      <div class="col-lg-9 text-center mt-5">
        <h1 class="heading" data-aos="fade-up">Services</h1>

        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Services</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<!-- Services Section -->
<div class="section bg-light">
  <div class="container">
    <div class="row">
      <!-- Repeatable Service Box -->
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="box-feature mb-4">
          <span class="flaticon-house mb-4 d-block"></span>
          <h3 class="text-black mb-3 font-weight-bold">Property Sales & Marketing </h3>
          <p class="text-black-50">
            Marketing and selling premium residential and commercial properties.
          </p>
          <p><a href="our-services.php#property-sales-marketing" class="learn-more">Read more</a></p>
        </div>
      </div>
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="box-feature mb-4">
          <span class="flaticon-house-2 mb-4 d-block-3"></span>
          <h3 class="text-black mb-3 font-weight-bold"> Property Management</h3>
          <p class="text-black-50">Comprehensive management services, including rent collection, maintenance, and 
            tenant relations. </p>
          <p><a href="our-services.php#property-management" class="learn-more">Read more</a></p>
        </div>
      </div>
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="500">
        <div class="box-feature mb-4">
          <span class="flaticon-building mb-4 d-block"></span>
          <h3 class="text-black mb-3 font-weight-bold">Property Leasing </h3>
          <p class="text-black-50">Short-term and long-term rental solutions for individuals, families, and corporate clients.</p>
          <p><a href="our-services.php#property-leasing" class="learn-more">Read more</a></p>
        </div>
      </div>
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="600">
        <div class="box-feature mb-4">
          <span class="flaticon-house-3 mb-4 d-block-1"></span>
          <h3 class="text-black mb-3 font-weight-bold"> Real Estate Development Consultancy </h3>
          <p class="text-black-50">Consult for developers and builders on the Design, construction, and delivery of 
              high-quality developments tailored to market needs.  </p>
          <p><a href="our-services.php#development-consultancy" class="learn-more">Read more</a></p>
        </div>
      </div>

      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
        <div class="box-feature mb-4">
          <span class="flaticon-house-4 mb-4 d-block"></span>
          <h3 class="text-black mb-3 font-weight-bold"> Investment Advisory</h3>
          <p class="text-black-50">
            Guiding clients on profitable real estate investment opportunities.
          </p>
          <p><a href="our-services.php#investment-advisory" class="learn-more">Read more</a></p>
        </div>
      </div>
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="400">
        <div class="box-feature mb-4">
          <span class="flaticon-building mb-4 d-block-3"></span>
          <h3 class="text-black mb-3 font-weight-bold">Facility Management </h3>
          <p class="text-black-50">
            Day-to-day running of residential and commercial buildings.
          </p>
          <p><a href="our-services.php#facility-management" class="learn-more">Read more</a></p>
        </div>
      </div>
      
      <div class="col-6 col-lg-3" data-aos="fade-up" data-aos-delay="600">
        <div class="box-feature mb-4">
          <span class="flaticon-house-1 mb-4 d-block-1"></span>
          <h3 class="text-black mb-3 font-weight-bold"> Property Valuation & Consultancy </h3>
          <p class="text-black-50">
            Accurate property valuation for sales, insurance, mortgage, and investment purposes.
          </p>
          <p><a href="our-services.php#property-valuation" class="learn-more">Read more</a></p>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Dynamic Testimonial Section -->
<?php include('inc/sections/inc_testimonials.php'); ?>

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
