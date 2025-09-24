<?php
session_start();
require_once 'cms/includes/db.php';

try {
    $requiredFields = ['title', 'description', 'price', 'address', 'city', 'state', 'type', 'bedrooms', 'bathrooms', 'size', 'name', 'email', 'phone'];
    foreach ($requiredFields as $field) {
        if (empty($_POST[$field])) {
            throw new Exception("Field '$field' is required.");
        }
    }

    // Sanitize inputs
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);

    $rawPrice = str_replace(',', '', $_POST['price']); // Remove commas from "1,000,000"
    $price = is_numeric($rawPrice) ? floatval($rawPrice) : 0;

    if ($price <= 0) {
          throw new Exception("Invalid price entered. Please enter a valid number.");
    }


    $address = trim($_POST['address']);
    $city = trim($_POST['city']);
    $state = trim($_POST['state']);
    $type = trim($_POST['type']);
    $bedrooms = (int)$_POST['bedrooms'];
    $bathrooms = (int)$_POST['bathrooms'];
    $size = (int)$_POST['size'];
    $status = 'pending';
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);

    // Upload images
    $uploadPath = 'cms/uploads/';
    if (!is_dir($uploadPath)) {
        mkdir($uploadPath, 0755, true);
    }

    $mainImage = null;
    $imagePaths = [];

    if (!empty($_FILES['featured_images']['name'][0])) {
        foreach ($_FILES['featured_images']['tmp_name'] as $index => $tmpName) {
            $originalName = $_FILES['featured_images']['name'][$index];
            $ext = strtolower(pathinfo($originalName, PATHINFO_EXTENSION));
            $allowed = ['jpg', 'jpeg', 'png', 'gif'];

            if (!in_array($ext, $allowed)) {
                throw new Exception("Invalid file type: $originalName");
            }

            $uniqueName = 'img_' . uniqid() . '.' . $ext;
            $targetFile = $uploadPath . $uniqueName;

            if (!move_uploaded_file($tmpName, $targetFile)) {
                throw new Exception("Failed to upload image: $originalName");
            }

            $imagePaths[] = $uniqueName;
        }

        // Set main image as first uploaded
        $mainImage = $imagePaths[0];
    }

    // Insert property
    $stmt = $pdo->prepare("INSERT INTO properties 
        (title, description, price, address, city, state, type, bedrooms, bathrooms, size, status, featured_image, name, email, phone) 
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $title, $description, $price, $address, $city, $state, $type,
        $bedrooms, $bathrooms, $size, $status, $mainImage, $name, $email, $phone
    ]);

    $propertyId = $pdo->lastInsertId();

    // Insert multiple images
    $stmtImg = $pdo->prepare("INSERT INTO property_images (property_id, image_path) VALUES (?, ?)");
    foreach ($imagePaths as $img) {
        $stmtImg->execute([$propertyId, $img]);
    }

    // Send email notification to admin
    $adminEmail = 'info@bricksandtowers.com/'; // Change to your admin email
    $subject = 'New Property Submission - Pending Approval';

    $message = "
    <html>
    <head><title>New Property Submission</title></head>
    <body>
        <p>A new property titled <strong>" . htmlspecialchars($title) . "</strong> has been submitted.</p>
        <p><strong>Submitted By:</strong> " . htmlspecialchars($name) . "<br>
           <strong>Email:</strong> " . htmlspecialchars($email) . "<br>
           <strong>Phone:</strong> " . htmlspecialchars($phone) . "</p>
        <p><strong>City:</strong> " . htmlspecialchars($city) . " — <strong>State:</strong> " . htmlspecialchars($state) . "</p>
        <p><a href='https://bricksandtowers.com/cms/view_external_property.php?id={$propertyId}'>Click here to review</a></p>
    </body>
    </html>";

    $headers  = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: noreply@bricksandtowers.com\r\n";

    mail($adminEmail, $subject, $message, $headers);

    // Save success data and redirect
    $_SESSION['submission_success'] = [
        'id' => $propertyId,
        'title' => $title,
        'name' => $name
    ];

    header("Location: sell-success.php");
    exit;

} catch (Exception $e) {
    $error = $e->getMessage();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Error Submitting Property</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-red-50 h-screen flex items-center justify-center">
    <div class="bg-white shadow-lg p-6 rounded max-w-md text-center">
        <h1 class="text-2xl font-bold text-red-600 mb-4">Submission Failed</h1>
        <p class="text-gray-700"><?= htmlspecialchars($error ?? 'Something went wrong.') ?></p>
        <a href="javascript:history.back()" class="mt-4 inline-block text-blue-600 hover:underline">Try again</a>
    </div>
</body>
</html>
