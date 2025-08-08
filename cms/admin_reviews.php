<?php
require_once 'includes/db.php'; // your DB connection

// Handle add/edit/delete POST actions here
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  if (isset($_POST['action'])) {
    if ($_POST['action'] === 'add') {
      $name = $_POST['reviewer_name'] ?? '';
      $rating = (int)($_POST['rating'] ?? 0);
      $review = $_POST['review_text'] ?? '';

      if ($name && $rating >= 1 && $rating <= 5 && $review) {
        $stmt = $pdo->prepare("INSERT INTO property_reviews (reviewer_name, rating, review_text) VALUES (?, ?, ?)");
        $stmt->execute([$name, $rating, $review]);
        header("Location: admin_reviews.php?msg=added");
        exit;
      }
    }

    if ($_POST['action'] === 'delete' && isset($_POST['id'])) {
      $stmt = $pdo->prepare("DELETE FROM property_reviews WHERE id = ?");
      $stmt->execute([(int)$_POST['id']]);
      header("Location: admin_reviews.php?msg=deleted");
      exit;
    }
  }
}

// Fetch all reviews
$reviews = $pdo->query("SELECT * FROM property_reviews ORDER BY created_at DESC")->fetchAll();

?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Manage Customer Reviews</title>
  <style>
    /* Navy blue dark mode and layout */
    body {
      background-color: #0b1a3f; /* navy blue */
      color: #e0e7ff; /* light periwinkle */
      font-family: Arial, sans-serif;
      margin: 0;
      padding: 20px;
    }
    .container {
      max-width: 900px;
      margin: 0 auto;
      padding: 0 20px;
    }
    h1, h2 {
      color: #e0e6ecff; /* light blue */
    }
    label {
      display: block;
      margin-top: 12px;
    }
    input[type="text"],
    input[type="number"],
    textarea {
      width: 100%;
      padding: 8px;
      margin-top: 6px;
      border: 1px solid #28466d; /* darker blue border */
      border-radius: 4px;
      background-color: #122b67; /* dark navy input bg */
      color: rgba(250, 250, 250, 1);
    }
    textarea {
      resize: vertical;
      height: 100px;
    }
    button {
      margin-top: 15px;
      background-color: #ffffffff; /* bright blue */
      border: none;
      padding: 10px 20px;
      border-radius: 6px;
      color: black;
      cursor: pointer;
      font-weight: bold;
      transition: background-color 0.3s ease;
    }
    button:hover {
      background-color: #c1c4cdff; /* darker blue hover */
    }
    table {
      border-collapse: collapse;
      width: 100%;
      margin-top: 30px;
      color: #ffffffff;
    }
    th, td {
      border: 1px solid #28466d;
      padding: 10px;
      text-align: left;
      vertical-align: middle;
    }
    th {
      background-color: #122b67; /* navy blue header */
    }
    tr:nth-child(even) {
      background-color: #122b67;
    }
    .msg {
      margin: 15px 0;
      padding: 10px;
      background-color: #121928
; /* medium navy */
      color: #bfdbfe;
      border-radius: 6px;
    }
    .mb-6 {
      margin-bottom: 1.5rem;
    }
    a.back-btn {
      text-decoration: none;
      display: inline-block;
      padding: 10px 20px;
      background-color: #2563eb;
      color: white;
      border-radius: 6px;
      transition: background-color 0.3s ease;
    }
    a.back-btn:hover {
      background-color: #fdfdfdff;
      color: black;
;
    }
  </style>
</head>
<body>
  <div class="container">
    <h1>Manage Customer Reviews</h1>

    <?php if (isset($_GET['msg'])): ?>
      <div class="msg"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <h2>Add New Review</h2>
    <form method="post" action="">
      <input type="hidden" name="action" value="add" />
      <label>
        Name:
        <input type="text" name="reviewer_name" required />
      </label>
      <label>
        Rating (1 to 5):
        <input type="number" name="rating" min="1" max="5" required />
      </label>
      <label>
        Review:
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
                <input type="hidden" name="action" value="delete" />
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                <button type="submit">Delete</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if(count($reviews) === 0): ?>
          <tr><td colspan="4" style="text-align:center; color:#a5b4fc;">No reviews found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <br />

    <div class="mb-6">
      <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>
  </div>
</body>
</html>
