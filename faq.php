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
        <h1 class="heading" data-aos="fade-up">Frequently Asked Questions</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">FAQ</li>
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
        <div class="accordion" id="faqAccordion">
          
          <div class="accordion-item mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                How do I purchase a property through Bricks and Stones?
              </button>
            </h2>
            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Browse our available properties, schedule a viewing, and our agents will guide you through the entire purchase process including documentation and financing options.
              </div>
            </div>
          </div>

          <div class="accordion-item mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                What payment methods do you accept?
              </button>
            </h2>
            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                We accept bank transfers, certified checks, and offer flexible payment plans. 
              </div>
            </div>
          </div>

          <div class="accordion-item mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                Do you offer property management services?
              </button>
            </h2>
            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Yes, we provide comprehensive property management including tenant screening, rent collection, maintenance, and regular property inspections.
              </div>
            </div>
          </div>

          <div class="accordion-item mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                What areas do you operate in?
              </button>
            </h2>
            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                We primarily operate in major Nigerian cities including Lagos, Abuja, Port Harcourt, and other emerging urban centers with high growth potential, and we treat client requests for properties in:
                <div class="mt-3">
                  <span class="d-inline-flex align-items-center me-3 mb-2">
                    <img src="https://flagcdn.com/w20/gh.png" alt="Ghana" class="me-1" style="width: 20px;"> Ghana
                  </span>
                  <span class="d-inline-flex align-items-center me-3 mb-2">
                    <img src="https://flagcdn.com/w20/ae.png" alt="UAE" class="me-1" style="width: 20px;"> U.A.E
                  </span>
                  <span class="d-inline-flex align-items-center me-3 mb-2">
                    <img src="https://flagcdn.com/w20/gb.png" alt="UK" class="me-1" style="width: 20px;"> U.K
                  </span>
                  <span class="d-inline-flex align-items-center me-3 mb-2">
                    <img src="https://flagcdn.com/w20/us.png" alt="USA" class="me-1" style="width: 20px;"> U.S.A
                  </span>
                  <span class="d-inline-flex align-items-center me-3 mb-2">
                    <img src="https://flagcdn.com/w20/za.png" alt="South Africa" class="me-1" style="width: 20px;"> South Africa
                  </span>
                </div>
              </div>
            </div>
          </div>

          <div class="accordion-item mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                How can I sell my property through your platform?
              </button>
            </h2>
            <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                Contact our team for a property evaluation. We'll assess your property, suggest improvements if needed, and list it on our platform with professional marketing support.
              </div>
            </div>
          </div>

          <div class="accordion-item mb-3">
            <h2 class="accordion-header">
              <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                Do you provide financing assistance?
              </button>
            </h2>
            <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
              <div class="accordion-body">
                We work with various financial institutions to help clients secure mortgages and provide guidance on financing options available for property purchases.
              </div>
            </div>
          </div>

        </div>

        <div class="mt-5 text-center">
          <div class="mb-4">
            <?php
            $siteLogo = get_setting($pdo, 'site_logo', '');
            $logoPath = $siteLogo ? '/property/cms/uploads/settings/' . $siteLogo : '';
            if ($siteLogo): ?>
              <img src="<?= htmlspecialchars($logoPath) ?>" alt="Logo" style="height: 80px; max-width: 300px;">
            <?php endif; ?>
          </div>
          <h4 class="text-primary mb-3">Still have questions?</h4>
          <p>Contact our support team for personalized assistance.</p>
          <a href="contact.php" class="btn btn-primary">Contact Us</a>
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