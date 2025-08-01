<?php
require_once 'includes/db.php';
require_once 'auth.php';

$errors = [];
$pageTitle = "Edit Lead";

if (!isset($_GET['id'])) {
    header('Location: leads.php');
    exit;
}

$id = (int)$_GET['id'];

// Fetch existing lead
$stmt = $pdo->prepare("SELECT * FROM leads WHERE id = ?");
$stmt->execute([$id]);
$lead = $stmt->fetch();

if (!$lead) {
    header('Location: leads.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name    = trim($_POST['name']);
    $phone   = trim($_POST['phone']);
    $message = trim($_POST['message']);
    $status  = $_POST['status'];

    if ($name === '') $errors[] = 'Name is required.';
    if ($phone === '') $errors[] = 'Phone number is required.';
    if (!preg_match('/^\+?[0-9\s\-]{7,20}$/', $phone)) $errors[] = 'Invalid phone number format.';
    if (!in_array($status, ['new', 'contacted', 'closed'])) $errors[] = 'Invalid status.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE leads SET name = ?, phone = ?, message = ?, status = ? WHERE id = ?");
        $stmt->execute([$name, $phone, $message, $status, $id]);

        header('Location: leads.php?updated=1');
        exit;
    }
}
?>

<!DOCTYPE html>
<html class="dark">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 font-sans">

<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-64 bg-white dark:bg-gray-800 p-6 space-y-6 shadow-md">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <!-- Main -->
    <main class="flex-1 p-8">
        <h1 class="text-3xl font-bold mb-6"><?= $pageTitle ?></h1>

        <!-- Errors -->
        <?php if (!empty($errors)): ?>
            <div class="mb-4 bg-red-100 text-red-700 px-4 py-2 rounded border border-red-300">
                <ul class="list-disc list-inside">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" class="bg-white dark:bg-gray-800 p-6 rounded shadow-md space-y-4 max-w-xl">
            <div>
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" name="name" value="<?= htmlspecialchars($lead['name']) ?>"
                    class="w-full px-3 py-2 rounded border dark:bg-gray-700 dark:text-white" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Phone Number</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($lead['phone']) ?>"
                    class="w-full px-3 py-2 rounded border dark:bg-gray-700 dark:text-white" required>
            </div>

            <div>
                <label class="block mb-1 font-medium">Message</label>
                <textarea name="message" rows="4"
                          class="w-full px-3 py-2 rounded border dark:bg-gray-700 dark:text-white"><?= htmlspecialchars($lead['message']) ?></textarea>
            </div>

            <div>
                <label class="block mb-1 font-medium">Status</label>
                <select name="status" class="w-full px-3 py-2 rounded border dark:bg-gray-700 dark:text-white">
                    <option value="new" <?= $lead['status'] === 'new' ? 'selected' : '' ?>>New</option>
                    <option value="contacted" <?= $lead['status'] === 'contacted' ? 'selected' : '' ?>>Contacted</option>
                    <option value="closed" <?= $lead['status'] === 'closed' ? 'selected' : '' ?>>Closed</option>
                </select>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Update Lead
            </button>
            <a href="leads.php" class="ml-2 text-sm text-gray-600 dark:text-gray-300 hover:underline">Cancel</a>
        </form>
    </main>
</div>

</body>
</html>
