<?php
require_once 'includes/db.php';
require_once 'auth.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: agents.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM agents WHERE id = ?");
$stmt->execute([$id]);
$agent = $stmt->fetch();

if (!$agent) {
    header("Location: agents.php");
    exit;
}

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = $_POST['name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    
    // Optional: handle file upload for photo
    $photo = $agent['photo'];
    if (!empty($_FILES['photo']['name'])) {
        $photo = time() . '_' . basename($_FILES['photo']['name']);
        move_uploaded_file($_FILES['photo']['tmp_name'], "uploads/agents/" . $photo);
    }

    $update = $pdo->prepare("UPDATE agents SET name = ?, email = ?, phone = ?, photo = ? WHERE id = ?");
    $update->execute([$name, $email, $phone, $photo, $id]);
    
    header("Location: agents.php?updated=1");
    exit;
}
?>

<!DOCTYPE html>
<html class="dark">
<head>
    <meta charset="UTF-8">
    <title>Edit Agent</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 p-6">
    <div class="max-w-xl mx-auto bg-white dark:bg-gray-800 p-6 rounded shadow">
        <h1 class="text-2xl font-bold mb-4">Edit Agent</h1>
        <form method="post" enctype="multipart/form-data" class="space-y-4">
            <input type="text" name="name" placeholder="Name" value="<?= htmlspecialchars($agent['name']) ?>" class="w-full p-2 border rounded">
            <input type="email" name="email" placeholder="Email" value="<?= htmlspecialchars($agent['email']) ?>" class="w-full p-2 border rounded">
            <input type="text" name="phone" placeholder="Phone" value="<?= htmlspecialchars($agent['phone']) ?>" class="w-full p-2 border rounded">

            <div>
                <label>Agent Photo</label><br>
                <?php if (!empty($agent['photo'])): ?>
                    <img src="uploads/agents/<?= htmlspecialchars($agent['photo']) ?>" class="w-24 h-24 rounded-full object-cover mb-2">
                <?php endif; ?>
                <input type="file" name="photo" class="w-full">
            </div>

            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Update Agent</button>
        </form>
    </div>
</body>
</html>
