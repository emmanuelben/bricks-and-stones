<?php
require_once 'cms/includes/db.php';  // DB connection

// Fetch all properties for dropdown
$properties = $pdo->query("SELECT id, title FROM properties ORDER BY title ASC")->fetchAll();

// Determine property preselection:
// Priority: POST (after submit attempt) > GET (link from property page) > null
$property_id = null;
$preselected_title = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Use posted property_id (so validation failures keep the selection)
    $property_id = !empty($_POST['property_id']) ? (int)$_POST['property_id'] : null;
} else {
    // Preselect from URL when user clicks from a property page
    $property_id = isset($_GET['property_id']) ? (int)$_GET['property_id'] : null;
}

// If we have a property_id (either from GET or POST), fetch its title for the header
if ($property_id) {
    $stmt = $pdo->prepare("SELECT title FROM properties WHERE id = ?");
    $stmt->execute([$property_id]);
    $preselected_title = $stmt->fetchColumn() ?: null;
}

// Initialize fields (kept across validation failures)
$name = $email = $phone = $subject = $message = "";
$error = "";

// Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name        = trim($_POST['name'] ?? '');
    $email       = trim($_POST['email'] ?? '');
    $phone       = trim($_POST['phone'] ?? '');
    $subject     = trim($_POST['subject'] ?? '');
    $message     = trim($_POST['message'] ?? '');
    // property_id already pulled from POST above

    if (!$name || !$email || !$phone || !$message) {
        $error = "Please fill in all required fields (Name, Email, Phone, Message).";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {
        $stmt = $pdo->prepare("
            INSERT INTO leads (name, email, phone, subject, message, property_id, status, created_at) 
            VALUES (?, ?, ?, ?, ?, ?, 'new', NOW())
        ");
        $inserted = $stmt->execute([$name, $email, $phone, $subject, $message, $property_id]);

        if ($inserted) {
            // Get property title for email if available
            $property_title = null;
            if ($property_id) {
                $stmtProp = $pdo->prepare("SELECT title FROM properties WHERE id = ?");
                $stmtProp->execute([$property_id]);
                $property_title = $stmtProp->fetchColumn();
            }

            // Email notification
            $to = 'emmanuelben1999@gmail.com'; // keep/change as needed
            $subject_email = "New Lead Submission" . ($property_title ? " - $property_title" : "");
            $body = "You have received a new lead via the contact form:\n\n";
            $body .= "Name: $name\nEmail: $email\nPhone: $phone\n";
            if ($property_title) {
                $body .= "Interested in: $property_title\n";
            }
            if ($subject) {
                $body .= "Subject: $subject\n";
            }
            $body .= "Message:\n$message\n\n";
            $body .= "Please check your CMS leads page for more details.";

            $headers = "From: no-reply@" . $_SERVER['SERVER_NAME'] . "\r\n";
            $headers .= "Reply-To: $email\r\n";
            @mail($to, $subject_email, $body, $headers);

            // Redirect to the public thank-you page (Option 2)
            header("Location: thank-you.php");
            exit;
        } else {
            $error = "Failed to submit your message. Please try again later.";
        }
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
      <div class="col-lg-9 text-center mt-5">
        <h1 class="heading" data-aos="fade-up">Contact Us</h1>

        <!-- SHOW property name if preselected -->
        <?php if ($preselected_title): ?>
          <h3 class="text-white mt-2" data-aos="fade-up" data-aos-delay="100">
            Regarding: <?= htmlspecialchars($preselected_title) ?>
          </h3>
        <?php endif; ?>

        <nav aria-label="breadcrumb" data-aos="fade-up" data-aos-delay="200">
          <ol class="breadcrumb text-center justify-content-center">
            <li class="breadcrumb-item"><a href="index.html">Home</a></li>
            <li class="breadcrumb-item active text-white-50" aria-current="page">Contact</li>
          </ol>
        </nav>
      </div>
    </div>
  </div>
</div>

<div class="section">
  <div class="container">
    <div class="row">
      <div class="col-lg-4 mb-5 mb-lg-0" data-aos="fade-up" data-aos-delay="100">
        <div class="contact-info">
          <div class="address mt-2">
            <i class="icon-room"></i>
            <h4 class="mb-2">Location:</h4>
            <p>260b, Ikorodu Crescent, Ikoyi, <br> Lagos</p>
          </div>
          <div class="open-hours mt-4">
            <i class="icon-clock-o"></i>
            <h4 class="mb-2">Open Hours:</h4>
            <p>Sunday-Friday:<br />08:00 AM - 11:00 PM</p>
          </div>
          <div class="email mt-4">
            <i class="icon-envelope"></i>
            <h4 class="mb-2">Email:</h4>
            <p>info@bricksandtowers.com</p>
          </div>
          <div class="phone mt-4">
            <i class="icon-phone"></i>
            <h4 class="mb-2">Call:</h4>
            <p>+234-706-614-6373</p>
          </div>
        </div>
      </div>

      <div class="col-lg-8" data-aos="fade-up" data-aos-delay="200">
        <?php if ($error): ?>
          <div class="alert alert-danger"><?= htmlspecialchars($error) ?></div>
        <?php endif; ?>
        <form method="POST" action="">
          <div class="row">
            <div class="col-6 mb-3">
              <input type="text" name="name" value="<?= htmlspecialchars($name) ?>" class="form-control" placeholder="Your Name" required />
            </div>
            <div class="col-6 mb-3">
              <input type="email" name="email" value="<?= htmlspecialchars($email) ?>" class="form-control" placeholder="Your Email" required />
            </div>
            <div class="col-6 mb-3">
              <input type="text" name="phone" value="<?= htmlspecialchars($phone) ?>" class="form-control" placeholder="Your Phone Number" required />
            </div>

            <!-- Property Selector -->
            <div class="col-12 mb-3">
              <select name="property_id" class="form-control">
                <option value="">-- Interested in a property? --</option>
                <?php foreach ($properties as $prop): ?>
                  <option value="<?= (int)$prop['id'] ?>" <?= ($property_id == $prop['id']) ? 'selected' : '' ?>>
                    <?= htmlspecialchars($prop['title']) ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="col-12 mb-3">
              <input type="text" name="subject" value="<?= htmlspecialchars($subject) ?>" class="form-control" placeholder="Subject" />
            </div>
            <div class="col-12 mb-3">
              <textarea name="message" cols="30" rows="7" class="form-control" placeholder="Message" required><?= htmlspecialchars($message) ?></textarea>
            </div>

            <div class="col-12">
              <input type="submit" value="Send Message" class="btn btn-primary" />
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
