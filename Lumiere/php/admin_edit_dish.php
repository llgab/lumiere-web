<?php
session_start();

// Security check: Make sure you are logged in
if (empty($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

require_once 'connection.php';

$dish = [
    'id' => '',
    'name' => '',
    'category_id' => '',
    'price' => '',
    'description' => '',
    'ingredients' => '',
    'allergens' => '',
    'image_url' => '',
    'badge' => ''
];

$error = '';

// Check if you are editing an existing dish
if (isset($_GET['id'])) {
    $stmt = $pdo->prepare("SELECT * FROM dishes WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $existingDish = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($existingDish) {
        $dish = $existingDish;
    }
}

// Fetch categories for the dropdown menu
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

// Handle form submission (Add or Update)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'] ?? '';
    $name = $_POST['name'] ?? '';
    $category_id = $_POST['category_id'] ?? '';
    $price = $_POST['price'] ?? '';
    $description = $_POST['description'] ?? '';
    $ingredients = $_POST['ingredients'] ?? '';
    $allergens = $_POST['allergens'] ?? '';
    $badge = $_POST['badge'] ?? '';
    
    // Default to the existing image if you don't upload a new one
    $image_url = $_POST['existing_image_url'] ?? ''; 

    // Handle File Upload
    if (isset($_FILES['image_upload']) && $_FILES['image_upload']['error'] === UPLOAD_ERR_OK) {
        // Define where you want to save the images
        $uploadDir = 'uploads/'; 
        
        // Automatically create the uploads folder if it doesn't exist yet
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        // Create a unique file name so images with the same name don't overwrite each other
        $fileName = uniqid() . '_' . basename($_FILES['image_upload']['name']);
        $targetFilePath = $uploadDir . $fileName;
        
        // Check if it's actually an image
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

        if (in_array($fileType, $allowedTypes)) {
            // Move the file from temporary storage to uploads folder
            if (move_uploaded_file($_FILES['image_upload']['tmp_name'], $targetFilePath)) {
                $image_url = $targetFilePath; // Update database with the new local file path
            } else {
                $error = "Sorry, there was an error saving your uploaded file.";
            }
        } else {
            $error = "Only JPG, JPEG, PNG, GIF, and WEBP files are allowed.";
        }
    }

    // Only save to DB if there are no upload errors and required fields are filled
    if (!$error && $name && $category_id && $price) {
        if ($id) {
            // UPDATE existing dish
            $stmt = $pdo->prepare("UPDATE dishes SET category_id = ?, name = ?, price = ?, description = ?, ingredients = ?, allergens = ?, image_url = ?, badge = ? WHERE id = ?");
            $stmt->execute([$category_id, $name, $price, $description, $ingredients, $allergens, $image_url, $badge, $id]);
        } else {
            // INSERT new dish
            $stmt = $pdo->prepare("INSERT INTO dishes (category_id, name, price, description, ingredients, allergens, image_url, badge) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
            $stmt->execute([$category_id, $name, $price, $description, $ingredients, $allergens, $image_url, $badge]);
        }
        
        // Redirect back to dashboard after saving
        header("Location: admin.php");
        exit;
    } elseif (!$error) {
        $error = "Please fill in all required fields (Name, Category, Price).";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumière | <?= $dish['id'] ? 'Edit Dish' : 'Add New Dish' ?></title>
    <style>
        :root {
            --bg-color: #0a0a0a;
            --bg-card: #151515;
            --accent-gold: #cda25b;
            --text-light: #f5f5f5;
            --text-muted: #999999;
            --font-heading: 'Playfair Display', Georgia, serif;
            --font-body: 'Inter', Helvetica, sans-serif;
        }

        body {
            background-color: var(--bg-color);
            color: var(--text-light);
            font-family: var(--font-body);
            margin: 0;
            padding: 2rem;
            display: flex;
            justify-content: center;
        }

        .container {
            width: 100%;
            max-width: 600px;
        }

        h1 { font-family: var(--font-heading); color: var(--accent-gold); margin-bottom: 1.5rem; }

        .form-card {
            background-color: var(--bg-card);
            border: 1px solid #222;
            padding: 2rem;
            border-radius: 4px;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        label {
            display: block;
            font-size: 0.8rem;
            color: var(--text-muted);
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 0.5rem;
        }

        input[type="text"], input[type="number"], select, textarea {
            width: 100%;
            padding: 0.8rem;
            background: var(--bg-color);
            border: 1px solid #333;
            color: var(--text-light);
            box-sizing: border-box;
            outline: none;
            font-family: var(--font-body);
        }
        
        input[type="file"] {
            color: var(--text-light);
            font-family: var(--font-body);
            font-size: 0.9rem;
        }

        textarea { resize: vertical; height: 100px; }

        .btn {
            background-color: var(--accent-gold);
            color: #000;
            padding: 0.8rem 1.5rem;
            text-decoration: none;
            font-size: 0.85rem;
            font-weight: bold;
            text-transform: uppercase;
            border: none;
            cursor: pointer;
            border-radius: 2px;
        }

        .btn-outline {
            background: transparent;
            color: var(--text-muted);
            border: 1px solid #333;
            margin-right: 1rem;
        }

        .btn-outline:hover { color: var(--text-light); border-color: var(--text-light); }

        .actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
        }

        .error { color: #ff4444; margin-bottom: 1rem; font-size: 0.9rem; }
        
        .current-image-preview {
            max-width: 150px;
            border-radius: 4px;
            margin-bottom: 0.5rem;
            border: 1px solid #333;
        }
    </style>
</head>
<body>

    <div class="container">
        <h1><?= $dish['id'] ? 'Edit Dish' : 'Add New Dish' ?></h1>
        
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>

        <div class="form-card">
            <!-- IMPORTANT: enctype="multipart/form-data" is required for file uploads -->
            <form method="POST" enctype="multipart/form-data">
                
                <!-- Hidden ID field to track if we are updating -->
                <input type="hidden" name="id" value="<?= $dish['id'] ?>">
                
                <!-- Hidden field to remember the old image in case you don't upload a new one -->
                <input type="hidden" name="existing_image_url" value="<?= htmlspecialchars($dish['image_url']) ?>">

                <div class="form-group">
                    <label for="name">Dish Name *</label>
                    <input type="text" id="name" name="name" value="<?= htmlspecialchars($dish['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="category_id">Category *</label>
                    <select id="category_id" name="category_id" required>
                        <option value="" disabled selected>Select Category</option>
                        <?php foreach ($categories as $cat): ?>
                            <option value="<?= $cat['id'] ?>" <?= ($dish['category_id'] == $cat['id']) ? 'selected' : '' ?>>
                                <?= htmlspecialchars($cat['name']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="form-group">
                    <label for="price">Price ($) *</label>
                    <input type="number" step="0.01" id="price" name="price" value="<?= htmlspecialchars($dish['price']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="badge">Badge (Optional, e.g., SIGNATURE, LIMITED)</label>
                    <input type="text" id="badge" name="badge" value="<?= htmlspecialchars($dish['badge']) ?>">
                </div>

                <!-- FILE UPLOAD SECTION -->
                <div class="form-group">
                    <label for="image_upload">Upload Dish Image</label>
                    
                    <?php if ($dish['image_url']): ?>
                        <!-- Shows you the current image if you are editing -->
                        <div>
                            <img src="<?= htmlspecialchars($dish['image_url']) ?>" alt="Current image" class="current-image-preview">
                            <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0;">Current Image</p>
                        </div>
                    <?php endif; ?>
                    
                    <input type="file" id="image_upload" name="image_upload" accept="image/*">
                    <p style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">Leave blank to keep the current image.</p>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description"><?= htmlspecialchars($dish['description']) ?></textarea>
                </div>

                <div class="form-group">
                    <label for="ingredients">Ingredients</label>
                    <input type="text" id="ingredients" name="ingredients" value="<?= htmlspecialchars($dish['ingredients']) ?>">
                </div>

                <div class="form-group">
                    <label for="allergens">Allergens</label>
                    <input type="text" id="allergens" name="allergens" value="<?= htmlspecialchars($dish['allergens']) ?>">
                </div>

                <div class="actions">
                    <a href="admin.php" class="btn btn-outline">&larr; Back to Dashboard</a>
                    <button type="submit" class="btn"><?= $dish['id'] ? 'Update Dish' : 'Save New Dish' ?></button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>