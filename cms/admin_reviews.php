<?php
require_once 'includes/db.php'; // your DB connection

// Handle add/edit/delete POST actions here
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
      $name = $_POST['reviewer_name'] ?? '';
      $rating = (int)($_POST['rating'] ?? 0);
      $review = $_POST['review_text'] ?? '';

      if ($name && $rating >=1 && $rating <=5 && $review) {
        $stmt = $pdo->prepare("INSERT INTO property_reviews (reviewer_name, rating, review_text) VALUES (?, ?, ?)");
        $stmt->execute([$name, $rating, $review]);
        header("Location: admin_reviews.php?msg=added");
        exit;
      }
    }

    if ($_POST['action'] === 'delete' && isset($_POST['id'])) {
      $stmt = $pdo->prepare("DELETE FROM property_reviews WHERE id = ?");
      $stmt->execute([ (int)$_POST['id'] ]);
      header("Location: admin_reviews.php?msg=deleted");
      exit;
    }
  }
}

// Fetch all reviews
$reviews = $pdo->query("SELECT * FROM property_reviews ORDER BY created_at DESC")->fetchAll();

?>

<!DOCTYPE html>
<html>
<head>
  <title>Manage Reviews</title>
  <style>
    label { display:block; margin-top:8px; }
    textarea { width: 100%; height: 80px; }
    table { border-collapse: collapse; width: 100%; margin-top: 20px; }
    th, td { border: 1px solid #ddd; padding: 8px; }
    th { background: #f4f4f4; }
  </style>
</head>
<body>
<h1>Manage Customer Reviews</h1>

<?php if (isset($_GET['msg'])): ?>
  <p><strong><?= htmlspecialchars($_GET['msg']) ?></strong></p>
<?php endif; ?>

<h2>Add New Review</h2>
<form method="post" action="">
  <input type="hidden" name="action" value="add">
  <label>Name: <input type="text" name="reviewer_name" required></label>
  <label>Rating (1 to 5): <input type="number" name="rating" min="1" max="5" required></label>
  <label>Review:
    <textarea name="review_text" required></textarea>
  </label>
  <button type="submit">Add Review</button>
</form>

<h2>Existing Reviews</h2>
<table>
  <thead>
    <tr>
      <th>Name</th>
      <th>Rating</th>
      <th>Review</th>
      <th>Actions</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($reviews as $r): ?>
      <tr>
        <td><?= htmlspecialchars($r['reviewer_name']) ?></td>
        <td><?= (int)$r['rating'] ?></td>
        <td><?= nl2br(htmlspecialchars($r['review_text'])) ?></td>
        <td>
          <form method="post" style="display:inline" onsubmit="return confirm('Delete this review?');">
            <input type="hidden" name="action" value="delete">
            <input type="hidden" name="id" value="<?= (int)$r['id'] ?>">
            <button type="submit">Delete</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

</body>
</html>
