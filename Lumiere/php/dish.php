<?php
// Connect to the database
require_once 'connection.php';

// Get the ID from the URL (e.g., dish.php?id=1)
$id = $_GET['id'] ?? null;
$dish = null;

// If an ID exists, fetch it from the database
if ($id) {
    $stmt = $pdo->prepare("SELECT * FROM dishes WHERE id = ?");
    $stmt->execute([$id]);
    $dish = $stmt->fetch(PDO::FETCH_ASSOC);
}

// If no ID was provided OR the dish wasn't found in the DB, sends you back to the menu
if (!$dish) {
    header("Location: menu.php");
    exit;
}

// 1. Start capturing the content
ob_start();
?>

    <!-- DISH DETAILS SECTION -->
    <main class="dish-section container">
        
        <!-- Breadcrumb / Back Link -->
        <a href="menu.php" class="back-link">&larr; Back to Menu</a>

        <div class="dish-grid">
            
            <!-- Left: Dynamic Image -->
            <div class="dish-image-wrapper">
                <?php if (!empty($dish['badge'])): ?>
                    <span class="badge"><?= htmlspecialchars($dish['badge']) ?></span>
                <?php endif; ?>
                <img src="<?= htmlspecialchars($dish['image_url']) ?>" alt="<?= htmlspecialchars($dish['name']) ?>">
            </div>

            <!-- Right: Dynamic Dish Information -->
            <div class="dish-info">
                <span class="section-label"><?= htmlspecialchars($dish['category'] ?? 'Main Course') ?></span>
                <h1 class="dish-title"><?= htmlspecialchars($dish['name']) ?></h1>
                <div class="dish-price">$<?= number_format($dish['price'], 2) ?></div>

                <p class="dish-description">
                    <?= nl2br(htmlspecialchars($dish['description'])) ?>
                </p>

                <!-- Ingredients & Allergens -->
                <div class="ingredients-box">
                    <h3>Ingredients</h3>
                    <p><?= htmlspecialchars($dish['ingredients']) ?></p>
                    
                    <?php if (!empty($dish['allergens'])): ?>
                        <h3 class="mt-1">Allergens</h3>
                        <p class="allergens-alert">Contains: <?= htmlspecialchars($dish['allergens']) ?></p>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </main>

<?php
// 2. Save the captured content into the variable
$page_content = ob_get_clean();

// 3. Define the page details (Dynamically set the page title to the dish name!)
$current_page = "menu"; // Keep 'menu' active in the nav bar
$page_title = "Lumière | " . htmlspecialchars($dish['name']);
$page_css = "../css/dish.css";

// 4. Load the layout
include "layout.php";
?>