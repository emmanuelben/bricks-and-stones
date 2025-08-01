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
        <h1 class="heading text-white" data-aos="fade-up">Sell Your Property</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Sell Property</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">

        <h2 class="text-center mb-4">Submit Property Details</h2>

        <form action="submit-property.php" method="POST" enctype="multipart/form-data" class="row g-3">

          <!-- Contact Info -->
          <div class="col-md-4">
            <label for="name" class="form-label">Your Name *</label>
            <input type="text" class="form-control" id="name" name="name" required>
          </div>

          <div class="col-md-4">
            <label for="email" class="form-label">Email Address *</label>
            <input type="email" class="form-control" id="email" name="email" required>
          </div>

          <div class="col-md-4">
            <label for="phone" class="form-label">Phone Number *</label>
            <input type="tel" class="form-control" id="phone" name="phone" required placeholder="+234...">
          </div>

          <!-- Title & Description -->
          <div class="col-md-12">
            <label for="title" class="form-label">Property Title *</label>
            <input type="text" class="form-control" id="title" name="title" required>
          </div>

          <div class="col-md-12">
            <label for="description" class="form-label">Description *</label>
            <textarea class="form-control" id="description" name="description" rows="5" required></textarea>
          </div>

          <!-- Price & Address -->
          <div class="col-md-4">
            <label for="price" class="form-label">Price (₦) *</label>
            <input type="number" class="form-control" id="price" name="price" required>
          </div>

          <div class="col-md-8">
            <label for="address" class="form-label">Address *</label>
            <input type="text" class="form-control" id="address" name="address" required>
          </div>

          <!-- City, State, Type -->
          <div class="col-md-4">
            <label for="city" class="form-label">City *</label>
            <input type="text" class="form-control" id="city" name="city" required>
          </div>

          <div class="col-md-4">
            <label for="state" class="form-label">State *</label>
            <input type="text" class="form-control" id="state" name="state" required>
          </div>

          <div class="col-md-4">
            <label for="type" class="form-label">Property Type *</label>
            <select class="form-select" id="type" name="type" required>
              <option value="">Select Type</option>
              <option value="Apartment">Apartment</option>
              <option value="House">House</option>
              <option value="Commercial">Commercial</option>
              <option value="Land">Land</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <!-- Bedrooms, Bathrooms, Size -->
          <div class="col-md-4">
            <label for="bedrooms" class="form-label">Bedrooms *</label>
            <input type="number" class="form-control" id="bedrooms" name="bedrooms" required>
          </div>

          <div class="col-md-4">
            <label for="bathrooms" class="form-label">Bathrooms *</label>
            <input type="number" class="form-control" id="bathrooms" name="bathrooms" required>
          </div>

          <div class="col-md-4">
            <label for="size" class="form-label">Size (sq ft) *</label>
            <input type="number" class="form-control" id="size" name="size" required>
          </div>

          <!-- Multiple Images -->
          <div class="col-md-12">
            <label for="featured_images" class="form-label">Upload Property Images *</label>
            <input type="file" class="form-control" id="featured_images" name="featured_images[]" accept="image/*" multiple required>
            <small class="text-muted">You can select more than one image (JPG, PNG, GIF).</small>
          </div>

          <!-- Submit -->
          <div class="col-md-12 text-center mt-4">
            <button type="submit" class="btn btn-primary px-5 py-2">Submit Property</button>
          </div>
        </form>

      </div>
    </div>
  </div>
</div>

<?php include('inc/sections/inc_footer.php') ?>

<div id="overlayer"></div>
<div class="loader"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>

<script src="js/bootstrap.bundle.min.js"></script>
<script src="js/aos.js"></script>
<script src="js/navbar.js"></script>
<script src="js/custom.js"></script>
</body>
</html>
