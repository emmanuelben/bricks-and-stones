<?php
// require_once 'path/to/db_connection.php'; 
// Assuming $pdo is your PDO instance

// Fetch reviews with property info
$stmt = $pdo->query("
  SELECT 
    r.reviewer_name, 
    r.rating, 
    r.review_text,
    p.title AS property_title,
    p.city
  FROM property_reviews r
  LEFT JOIN properties p ON r.property_id = p.id
  ORDER BY r.created_at DESC
");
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
                $stars = (int)$review['rating'];
                for ($i = 1; $i <= 5; $i++) {
                  echo $i <= $stars 
                    ? '<span class="icon-star text-warning"></span>' 
                    : '<span class="icon-star-empty text-warning"></span>';
                }
                ?>
              </div>

              <h3 class="h5 text-primary mb-1"><?= htmlspecialchars($review['reviewer_name']) ?></h3>

              <?php if (!empty($review['property_title']) && !empty($review['city'])): ?>
                <p class="mb-3">
                  <strong><?= htmlspecialchars($review['property_title']) ?>, <?= htmlspecialchars($review['city']) ?> – Nigeria</strong>
                </p>
              <?php endif; ?>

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
