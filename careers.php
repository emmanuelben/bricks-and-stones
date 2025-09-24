<?php 
require_once 'cms/includes/db.php';

$success = false;
$error = '';

if ($_POST) {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $position = $_POST['position'] ?? '';
    $message = $_POST['message'] ?? '';
    $cvFile = '';
    
    // Handle file upload
    if (isset($_FILES['cv']) && $_FILES['cv']['error'] === UPLOAD_ERR_OK) {
        $uploadDir = 'cms/uploads/cvs/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        
        $fileExtension = strtolower(pathinfo($_FILES['cv']['name'], PATHINFO_EXTENSION));
        $allowedExtensions = ['pdf', 'doc', 'docx'];
        
        if (in_array($fileExtension, $allowedExtensions)) {
            $cvFile = 'cv_' . time() . '_' . uniqid() . '.' . $fileExtension;
            $uploadPath = $uploadDir . $cvFile;
            
            if (move_uploaded_file($_FILES['cv']['tmp_name'], $uploadPath)) {
                // File uploaded successfully
            } else {
                $cvFile = '';
            }
        }
    }
    
    if ($name && $email && $phone && $position && $message) {
        try {
            // First try with cv_file column
            $stmt = $pdo->prepare("INSERT INTO job_applications (name, email, phone, position, message, cv_file, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
            $stmt->execute([$name, $email, $phone, $position, $message, $cvFile]);
            $success = true;
        } catch (Exception $e) {
            // If cv_file column doesn't exist, try without it
            try {
                $stmt = $pdo->prepare("INSERT INTO job_applications (name, email, phone, position, message, created_at) VALUES (?, ?, ?, ?, ?, NOW())");
                $stmt->execute([$name, $email, $phone, $position, $message]);
                $success = true;
                if ($cvFile) {
                    $error = 'Application submitted but CV upload failed. Please email your CV separately.';
                }
            } catch (Exception $e2) {
                $error = 'Database error: ' . $e2->getMessage();
            }
        }
    } else {
        $error = 'Please fill in all required fields.';
    }
}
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
      <div class="col-lg-9 text-center mx-auto">
        <h1 class="heading" data-aos="fade-up">Careers</h1>
        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.php">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Careers</li>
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
        <h2 class="font-weight-bold heading text-primary mb-4" data-aos="fade-up">Join Our Team</h2>
        <p class="text-black-50" data-aos="fade-up" data-aos-delay="100">
          Build your career with Nigeria's leading real estate development company. We offer exciting opportunities for growth, innovation, and professional development.
        </p>
      </div>
    </div>

    <div class="row mb-5">
      <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="100">
        <div class="service-1 dark">
          <span class="icon-briefcase"></span>
          <div>
            <h3>Real Estate Agents</h3>
            <p>Join our sales team and help clients find their dream properties while earning competitive commissions.</p>
            <a href="#apply" class="btn btn-outline-primary btn-sm mt-2">Apply Now</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="200">
        <div class="service-1 dark">
          <span class="icon-home2"></span>
          <div>
            <h3>Project Managers</h3>
            <p>Lead development projects from conception to completion with our experienced construction teams.</p>
            <a href="#apply" class="btn btn-outline-primary btn-sm mt-2">Apply Now</a>
          </div>
        </div>
      </div>
      <div class="col-lg-4 mb-4" data-aos="fade-up" data-aos-delay="300">
        <div class="service-1 dark">
          <span class="icon-person"></span>
          <div>
            <h3>Marketing Specialists</h3>
            <p>Drive our marketing initiatives and help expand our brand presence across Nigeria.</p>
            <a href="#apply" class="btn btn-outline-primary btn-sm mt-2">Apply Now</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="section bg-light">
  <div class="container">
    <div class="row">
      <div class="col-lg-6 mb-4">
        <h3 class="text-primary mb-3" data-aos="fade-up">Why Work With Us?</h3>
        <div class="d-flex feature-h mb-3" data-aos="fade-up" data-aos-delay="100">
          <span class="wrap-icon me-3">
            <span class="icon-key"></span>
          </span>
          <div class="feature-text">
            <h4 class="heading">Competitive Benefits</h4>
            <p class="text-black-50">Comprehensive health insurance, performance bonuses, and career development programs.</p>
          </div>
        </div>
        <div class="d-flex feature-h mb-3" data-aos="fade-up" data-aos-delay="200">
          <span class="wrap-icon me-3">
            <span class="icon-map"></span>
          </span>
          <div class="feature-text">
            <h4 class="heading">Growth Opportunities</h4>
            <p class="text-black-50">Clear career progression paths and opportunities to work on high-profile projects.</p>
          </div>
        </div>
        <div class="d-flex feature-h mb-3" data-aos="fade-up" data-aos-delay="300">
          <span class="wrap-icon me-3">
            <span class="icon-person"></span>
          </span>
          <div class="feature-text">
            <h4 class="heading">Team Culture</h4>
            <p class="text-black-50">Collaborative work environment with supportive colleagues and leadership.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-6" data-aos="fade-up" data-aos-delay="400">
        <div class="img-about dots">
          <img src="images/hero_bg_2.jpg" alt="Team" class="img-fluid" />
        </div>
      </div>
    </div>
  </div>
</div>

<div class="section" id="apply">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-8">
        <h3 class="text-primary mb-4 text-center" data-aos="fade-up">Apply for a Position</h3>
        
        <?php if ($success): ?>
        <div class="alert alert-success" data-aos="fade-up">
          <strong>Success!</strong> Your application has been submitted successfully. We will contact you soon.
        </div>
        <?php endif; ?>
        
        <?php if ($error): ?>
        <div class="alert alert-danger" data-aos="fade-up">
          <strong>Error!</strong> <?= htmlspecialchars($error) ?>
        </div>
        <?php endif; ?>
        
        <form method="POST" enctype="multipart/form-data" class="form-contact-agent" data-aos="fade-up" data-aos-delay="200">
          <div class="row">
            <div class="col-md-6 mb-3">
              <input type="text" name="name" class="form-control" placeholder="Full Name" value="<?= htmlspecialchars($_POST['name'] ?? '') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <input type="email" name="email" class="form-control" placeholder="Email Address" value="<?= htmlspecialchars($_POST['email'] ?? '') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <input type="tel" name="phone" class="form-control" placeholder="Phone Number" value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>" required>
            </div>
            <div class="col-md-6 mb-3">
              <select name="position" class="form-control" required>
                <option value="">Select Position</option>
                <option value="agent" <?= ($_POST['position'] ?? '') === 'agent' ? 'selected' : '' ?>>Real Estate Agent</option>
                <option value="manager" <?= ($_POST['position'] ?? '') === 'manager' ? 'selected' : '' ?>>Project Manager</option>
                <option value="marketing" <?= ($_POST['position'] ?? '') === 'marketing' ? 'selected' : '' ?>>Marketing Specialist</option>
                <option value="other" <?= ($_POST['position'] ?? '') === 'other' ? 'selected' : '' ?>>Other</option>
              </select>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label">Upload CV (PDF, DOC, DOCX)</label>
              <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx">
            </div>
            <div class="col-12 mb-3">
              <textarea name="message" class="form-control" rows="5" placeholder="Tell us about yourself and why you're interested in this position..." required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
            </div>
            <div class="col-12">
              <input type="submit" value="Submit Application" class="btn btn-primary">
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<?php include('inc/sections/inc_footer.php') ?>

</body>
</html>t>
            </div>
            <div class="col-12 mb-3">
              <textarea name="message" class="form-control" rows="5" placeholder="Tell us about your experience and why you want to join our team" required><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
            </div>
            <div class="col-12 mb-3">
              <input type="file" name="cv" class="form-control" accept=".pdf,.doc,.docx" placeholder="Upload Resume">
              <small class="text-muted">Upload your resume (PDF, DOC, DOCX)</small>
            </div>
            <div class="col-12">
              <button type="submit" class="btn btn-primary">Submit Application</button>
            </div>
          </div>
        </form>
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