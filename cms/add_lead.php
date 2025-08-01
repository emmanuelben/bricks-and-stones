<?php
require_once 'includes/db.php';
require_once 'auth.php';

$pageTitle = "Add Lead";
$errors = [];

// Fetch available properties for dropdown
$properties = $pdo->query("SELECT id, title FROM properties ORDER BY title ASC")->fetchAll();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $property_id = $_POST['property_id'] ?? '';
    $name        = trim($_POST['name']);
    $phone       = trim($_POST['phone']);
    $message     = trim($_POST['message']);

    // Validation
    if ($property_id === '' || !is_numeric($property_id)) $errors[] = 'Please select a valid property.';
    if ($name === '')    $errors[] = 'Name is required.';
    if ($phone === '')   $errors[] = 'Phone number is required.';
    if (!preg_match('/^\+?[0-9\s\-]{7,20}$/', $phone)) $errors[] = 'Invalid phone number.';
    if ($message === '') $errors[] = 'Message is required.';

    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO leads (property_id, name, phone, message, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$property_id, $name, $phone, $message]);
        header('Location: leads.php?success=1');
        exit;
    }
}
?>
<!DOCTYPE html>
<html class="dark">
<head>
    <meta charset="UTF-8">
    <title><?= $pageTitle ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-800 dark:text-gray-200 font-sans">

<div class="flex min-h-screen">

    <!-- Sidebar -->
    <aside class="w-64 bg-white dark:bg-gray-800 p-6 space-y-6 shadow-md hidden md:block">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <!-- Main Content -->
    <main class="flex-1 p-8">
        <h1 class="text-3xl font-bold mb-6">Add New Lead</h1>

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
                <label class="block mb-1 font-medium">Property</label>
                <select name="property_id" class="w-full px-3 py-2 rounded border dark:bg-gray-700 dark:text-white">
                    <option value="">-- Select Property --</option>
                    <?php foreach ($properties as $property): ?>
                        <option value="<?= $property['id'] ?>" <?= (($_POST['property_id'] ?? '') == $property['id']) ? 'selected' : '' ?>>
                            <?= htmlspecialchars($property['title']) ?>
                        </option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div>
                <label class="block mb-1 font-medium">Name</label>
                <input type="text" name="name" class="w-full px-3 py-2 rounded border dark:bg-gray-700 dark:text-white"
                       value="<?= htmlspecialchars($_POST['name'] ?? '') ?>">
            </div>

            <div>
                <label class="block mb-1 font-medium">Phone</label>
                <input type="text" name="phone" class="w-full px-3 py-2 rounded border dark:bg-gray-700 dark:text-white"
                       value="<?= htmlspecialchars($_POST['phone'] ?? '') ?>">
            </div>

            <div>
                <label class="block mb-1 font-medium">Message</label>
                <textarea name="message" rows="4" class="w-full px-3 py-2 rounded border dark:bg-gray-700 dark:text-white"><?= htmlspecialchars($_POST['message'] ?? '') ?></textarea>
            </div>

            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">
                Save Lead
            </button>
            <a href="leads.php" class="ml-2 text-sm text-gray-600 dark:text-gray-300 hover:underline">Cancel</a>
        </form>
    </main>
</div>

<script>
function toggleDark() {
    const html = document.documentElement;
    html.classList.toggle('dark');
    localStorage.setItem('theme', html.classList.contains('dark') ? 'dark' : 'light');
}
if (localStorage.getItem('theme') === 'dark') {
    document.documentElement.classList.add('dark');
}
</script>

</body>
</html>
