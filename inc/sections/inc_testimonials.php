<?php
// Connect to your DB
// require_once 'path/to/db_connection.php'; 
// Assuming $pdo is your PDO instance

// Fetch reviews
$stmt = $pdo->query("SELECT reviewer_name, rating, review_text FROM property_reviews ORDER BY created_at DESC");
$reviews = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="section sec-testimonials">
  <div class="container">
    <div class="row mb-5 align-items-center">
      <div class="col-md-6">
        <h2 class="font-weight-bold heading text-primary mb-4 mb-md-0">
          Customer Says
        </h2>
      </div>
      <div class="col-md-6 text-md-end">
        <div id="testimonial-nav">
          <span class="prev" data-controls="prev">Prev</span>
          <span class="next" data-controls="next">Next</span>
        </div>
      </div>
    </div>

    <div class="testimonial-slider-wrap">
      <div class="testimonial-slider">
        <?php foreach ($reviews as $review): ?>
          <div class="item">
            <div class="testimonial">
              <div class="rate">
                <?php 
                // Display stars according to rating
                $stars = (int)$review['rating'];
                for ($i = 1; $i <= 5; $i++) {
                  if ($i <= $stars) {
                    echo '<span class="icon-star text-warning"></span>';
                  } else {
                    echo '<span class="icon-star-empty text-warning"></span>'; // optional empty star
                  }
                }
                ?>
              </div>
              <h3 class="h5 text-primary mb-4"><?= htmlspecialchars($review['reviewer_name']) ?></h3>
              <blockquote>
                <p>&ldquo;<?= nl2br(htmlspecialchars($review['review_text'])) ?>&rdquo;</p>
              </blockquote>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>
