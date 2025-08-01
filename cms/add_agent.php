<?php
require_once 'includes/db.php';
require_once 'auth.php';

$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    // Upload photo if provided
    $photo = '';
    if (!empty($_FILES['photo']['name'])) {
        $uploadDir = 'uploads/agents/';
        if (!is_dir($uploadDir)) mkdir($uploadDir, 0755, true);

        $photoName = time() . '_' . basename($_FILES['photo']['name']);
        $uploadFile = $uploadDir . $photoName;

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $uploadFile)) {
            $photo = $photoName;
        } else {
            $errors[] = "Failed to upload photo.";
        }
    }

    // Validation
    if (empty($name) || empty($email) || empty($phone)) {
        $errors[] = "All fields are required.";
    }

    // Check for duplicate email
    $check = $pdo->prepare("SELECT COUNT(*) FROM agents WHERE email = ?");
    $check->execute([$email]);
    $exists = $check->fetchColumn();

    if ($exists) {
        $errors[] = "An agent with this email already exists.";
    }

    // Insert agent if no errors
    if (empty($errors)) {
        $stmt = $pdo->prepare("INSERT INTO agents (name, email, phone, photo, created_at) VALUES (?, ?, ?, ?, NOW())");
        $stmt->execute([$name, $email, $phone, $photo]);
        $success = true;
    }
}
?>

<!DOCTYPE html>
<html lang="en" class="dark">
<head>
    <meta charset="UTF-8">
    <title>Add Agent</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('mobileSidebar').classList.toggle('hidden');
        }
        function toggleDark() {
            document.documentElement.classList.toggle('dark');
            localStorage.setItem('theme', document.documentElement.classList.contains('dark') ? 'dark' : 'light');
        }
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        }
    </script>
</head>
<body class="bg-gray-100 dark:bg-gray-900 text-gray-900 dark:text-gray-100 font-sans">

<div class="flex min-h-screen">

    <!-- Desktop Sidebar -->
    <aside class="hidden md:flex md:flex-col w-64 bg-white dark:bg-gray-800 p-6 shadow-md fixed h-full">
        <?php include 'includes/sidebar.php'; ?>
    </aside>

    <!-- Mobile Sidebar -->
    <div id="mobileSidebar" class="md:hidden fixed inset-0 bg-black bg-opacity-50 z-40 hidden">
        <aside class="w-64 bg-white dark:bg-gray-800 h-full p-6 shadow-md">
            <button onclick="toggleSidebar()" class="mb-4 text-red-500 font-bold text-lg">× Close</button>
            <?php include 'includes/sidebar.php'; ?>
        </aside>
    </div>

    <!-- Main Content -->
    <main class="flex-1 flex flex-col ml-0 md:ml-64 p-4 md:p-6">

        <!-- Mobile Header -->
        <div class="md:hidden flex items-center justify-between mb-4">
            <button onclick="toggleSidebar()" class="text-2xl">☰</button>
            <h1 class="text-xl font-bold">Add Agent</h1>
        </div>

        <!-- Page Title -->
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl md:text-3xl font-bold">➕ Add Agent</h1>
            <a href="agents.php" class="bg-gray-300 dark:bg-gray-700 hover:bg-gray-400 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 px-4 py-2 rounded">
                ← Back to Agents
            </a>
        </div>

        <!-- Success Message -->
        <?php if ($success): ?>
            <div class="mb-4 bg-green-100 text-green-800 px-4 py-3 rounded border border-green-300 text-sm">
                ✅ Agent added successfully. Redirecting to agents list...
            </div>
            <script>
                setTimeout(() => {
                    window.location.href = 'agents.php';
                }, 2000);
            </script>
        <?php endif; ?>

        <!-- Error Messages -->
        <?php if (!empty($errors)): ?>
            <div class="mb-4 bg-red-100 text-red-800 px-4 py-3 rounded border border-red-300 text-sm">
                <ul class="list-disc pl-5">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <!-- Add Agent Form -->
        <form method="POST" enctype="multipart/form-data" class="space-y-6 max-w-2xl">
            <div>
                <label class="block mb-1 font-medium">Full Name</label>
                <input type="text" name="name" required class="w-full px-4 py-2 border rounded-md dark:bg-gray-800 dark:border-gray-600 focus:ring focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium">Email Address</label>
                <input type="email" name="email" required class="w-full px-4 py-2 border rounded-md dark:bg-gray-800 dark:border-gray-600 focus:ring focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium">Phone Number</label>
                <input type="text" name="phone" required class="w-full px-4 py-2 border rounded-md dark:bg-gray-800 dark:border-gray-600 focus:ring focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium">Photo (optional)</label>
                <input 
                    type="file" 
                    name="photo" 
                    accept="image/*"
                    class="block w-full text-sm text-gray-200 dark:text-gray-400 file:bg-blue-600 file:text-white file:px-4 file:py-2 file:rounded file:border-0 hover:file:bg-blue-700"
                    onchange="previewPhoto(event)"
                >
                <div id="photoPreview" class="mt-3 hidden">
                    <p class="mb-1 text-sm text-gray-500 dark:text-gray-400">Preview:</p>
                    <img id="previewImage" src="#" alt="Image preview" class="w-32 h-32 object-cover rounded border border-gray-300 dark:border-gray-700">
                </div>
            </div>

            <div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-md text-sm font-semibold">
                    Save Agent
                </button>
            </div>
        </form>

    </main>
</div>

<script>
function previewPhoto(event) {
    const input = event.target;
    const preview = document.getElementById('photoPreview');
    const img = document.getElementById('previewImage');

    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            img.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>

</body>
</html>
