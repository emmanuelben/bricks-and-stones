<?php
require_once 'includes/db.php'; // your DB connection

// Handle add/update/delete POST actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'add') {
            $property_id = (int)($_POST['property_id'] ?? 0);
            $name = trim($_POST['reviewer_name'] ?? '');
            $rating = (int)($_POST['rating'] ?? 0);
            $review = trim($_POST['review_text'] ?? '');

            if ($property_id && $name && $rating >= 1 && $rating <= 5 && $review) {
                $stmt = $pdo->prepare("
                    INSERT INTO property_reviews (property_id, reviewer_name, rating, review_text)
                    VALUES (?, ?, ?, ?)
                ");
                $stmt->execute([$property_id, $name, $rating, $review]);
                header("Location: admin_reviews.php?msg=added");
                exit;
            }
        }

        if ($_POST['action'] === 'update' && isset($_POST['id'])) {
            $id = (int)$_POST['id'];
            $property_id = (int)($_POST['property_id'] ?? 0);
            $name = trim($_POST['reviewer_name'] ?? '');
            $rating = (int)($_POST['rating'] ?? 0);
            $review = trim($_POST['review_text'] ?? '');

            if ($id && $property_id && $name && $rating >= 1 && $rating <= 5 && $review) {
                $stmt = $pdo->prepare("
                    UPDATE property_reviews
                    SET property_id = ?, reviewer_name = ?, rating = ?, review_text = ?
                    WHERE id = ?
                ");
                $stmt->execute([$property_id, $name, $rating, $review, $id]);
                header("Location: admin_reviews.php?msg=updated");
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

// Fetch properties for dropdown
$properties = $pdo->query("SELECT id, title, city FROM properties ORDER BY title ASC")->fetchAll();

// Fetch all reviews with property info
$reviews = $pdo->query("
    SELECT r.*, p.title AS property_title, p.city, p.price
    FROM property_reviews r
    JOIN properties p ON r.property_id = p.id
    ORDER BY r.created_at DESC
")->fetchAll();

// Load review for editing if edit_id is set
$edit_review = null;
if (isset($_GET['edit_id'])) {
    $edit_id = (int)$_GET['edit_id'];
    $stmt = $pdo->prepare("SELECT * FROM property_reviews WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_review = $stmt->fetch();
}
?>
<!DOCTYPE html>
<html lang="en" class="dark">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Manage Customer Reviews</title>
<style>
    body {
        background-color: #0b1a3f;
        color: #e0e7ff;
        font-family: Arial, sans-serif;
        margin: 0;
        padding: 20px;
    }
    .container {
        max-width: 1000px;
        margin: 0 auto;
        padding: 0 20px;
    }
    h1, h2 { color: #e0e6ecff; }
    label { display: block; margin-top: 12px; }
    select, input[type="text"], input[type="number"], textarea {
        width: 100%;
        padding: 8px;
        margin-top: 6px;
        border: 1px solid #28466d;
        border-radius: 4px;
        background-color: #122b67;
        color: #fff;
    }
    textarea { resize: vertical; height: 100px; }
    button {
        margin-top: 15px;
        background-color: #fff;
        border: none;
        padding: 10px 20px;
        border-radius: 6px;
        color: black;
        cursor: pointer;
        font-weight: bold;
        transition: background-color 0.3s ease;
    }
    button:hover { background-color: #c1c4cdff; }
    table {
        border-collapse: collapse;
        width: 100%;
        margin-top: 30px;
        color: #fff;
    }
    th, td {
        border: 1px solid #28466d;
        padding: 10px;
        text-align: left;
    }
    th { background-color: #122b67; }
    tr:nth-child(even) { background-color: #122b67; }
    .msg {
        margin: 15px 0;
        padding: 10px;
        background-color: #121928;
        color: #bfdbfe;
        border-radius: 6px;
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
    a.back-btn:hover { background-color: #fdfdfd; color: black; }
    /* Mobile responsive */
    @media (max-width: 768px) {
        table, thead, tbody, th, td, tr {
            display: block;
        }
        thead tr {
            display: none;
        }
        tr {
            margin-bottom: 15px;
            border: 1px solid #28466d;
            border-radius: 6px;
            background-color: #122b67;
            padding: 10px;
        }
        td {
            border: none;
            padding: 6px 0;
        }
        td::before {
            font-weight: bold;
            display: block;
            color: #bfdbfe;
        }
        td:nth-child(1)::before { content: "Property"; }
        td:nth-child(2)::before { content: "Name"; }
        td:nth-child(3)::before { content: "Rating"; }
        td:nth-child(4)::before { content: "Review"; }
        td:nth-child(5)::before { content: "Actions"; }
    }
</style>
</head>
<body>
<div class="container">
    <h1>Manage Customer Reviews</h1>

    <?php if (isset($_GET['msg'])): ?>
      <div class="msg"><?= htmlspecialchars($_GET['msg']) ?></div>
    <?php endif; ?>

    <h2><?= $edit_review ? "Edit Review" : "Add New Review" ?></h2>
    <form method="post" action="">
      <input type="hidden" name="action" value="<?= $edit_review ? "update" : "add" ?>" />
      <?php if ($edit_review): ?>
        <input type="hidden" name="id" value="<?= (int)$edit_review['id'] ?>" />
      <?php endif; ?>
      <label>
        Property:
        <select name="property_id" required>
          <option value="">Select a property...</option>
          <?php foreach ($properties as $p): ?>
            <option value="<?= $p['id'] ?>"
              <?= ($edit_review && $edit_review['property_id'] == $p['id']) ? 'selected' : '' ?>>
              <?= htmlspecialchars($p['title']) ?> - <?= htmlspecialchars($p['city']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </label>
      <label>
        Name:
        <input type="text" name="reviewer_name" required value="<?= htmlspecialchars($edit_review['reviewer_name'] ?? '') ?>" />
      </label>
      <label>
        Rating (1 to 5):
        <input type="number" name="rating" min="1" max="5" required value="<?= htmlspecialchars($edit_review['rating'] ?? '') ?>" />
      </label>
      <label>
        Review:
        <textarea name="review_text" required><?= htmlspecialchars($edit_review['review_text'] ?? '') ?></textarea>
      </label>
      <button type="submit"><?= $edit_review ? "Update Review" : "Add Review" ?></button>
      <?php if ($edit_review): ?>
        <a href="admin_reviews.php" style="margin-left: 10px; color: #a5b4fc;">Cancel Edit</a>
      <?php endif; ?>
    </form>

    <h2>Existing Reviews</h2>
    <table>
      <thead>
        <tr>
          <th>Property</th>
          <th>Name</th>
          <th>Rating</th>
          <th>Review</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody>
        <?php foreach ($reviews as $r): ?>
          <tr>
            <td>
              <strong><?= htmlspecialchars($r['property_title']) ?></strong><br>
              <?= htmlspecialchars($r['city']) ?> — ₦<?= number_format($r['price']) ?>
            </td>
            <td><?= htmlspecialchars($r['reviewer_name']) ?></td>
            <td><?= (int)$r['rating'] ?></td>
            <td><?= nl2br(htmlspecialchars($r['review_text'])) ?></td>
            <td>
              <form method="post" style="display:inline" onsubmit="return confirm('Delete this review?');">
                <input type="hidden" name="action" value="delete" />
                <input type="hidden" name="id" value="<?= (int)$r['id'] ?>" />
                <button type="submit">Delete</button>
              </form>

              <form method="get" style="display:inline; margin-left:6px;">
                <input type="hidden" name="edit_id" value="<?= (int)$r['id'] ?>" />
                <button type="submit">Edit</button>
              </form>
            </td>
          </tr>
        <?php endforeach; ?>
        <?php if (count($reviews) === 0): ?>
          <tr><td colspan="5" style="text-align:center; color:#a5b4fc;">No reviews found.</td></tr>
        <?php endif; ?>
      </tbody>
    </table>

    <br />
    <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
</div>
</body>
</html>
