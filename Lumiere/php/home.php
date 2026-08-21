<?php
// Connect to the database
require_once 'connection.php';

// Fetch items that have a badge (like 'SIGNATURE') or just grab the first 3 items
$stmt = $pdo->query("SELECT * FROM dishes WHERE badge IS NOT NULL AND badge != '' LIMIT 3");
$signatureDishes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If there's not enough featured dishes with badges yet, fallback to getting any 3 dishes
if (empty($signatureDishes)) {
    $stmt = $pdo->query("SELECT * FROM dishes LIMIT 3");
    $signatureDishes = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// 1. Start capturing the content
ob_start();
?>

    <main>
        <!-- HERO SECTION -->
        <header class="hero">
            <div class="container">
                <span class="section-label">The Dining Experience</span>
                <h1>Where light meets shadow.<br>Where flavor finds its form.</h1>
                <div class="hero-actions">
                    <a href="menu.php" class="btn">Explore Menu</a>
                    <a href="reservations.php" class="btn btn-secondary">Book a Table</a>
                </div>
            </div>
        </header>

        <!-- ABOUT SECTION -->
        <section class="about container">
            <div class="about-text">
                <span class="section-label">Concept</span>
                <h2>The Architecture of Taste</h2>
                <p>At Lumière, we believe dining extends beyond the plate, permeating through the shadows of our minimal space. By embracing the unseen, we heighten the senses, allowing the pure, unadulterated flavors of our carefully sourced ingredients to take center stage. Experience a culinary journey guided by tradition, mystery, and mastery.</p>
                <ul>
                    <li>Contemporary French Cuisine</li>
                    <li>Ambient, low-light architectural dining</li>
                    <li>Chef's Tasting Menu & À La Carte Options</li>
                </ul>
            </div>
            <div class="about-images">
                <img src="../img/arc1.jpg" alt="French wine being poured">
                <img src="../img/arc2.jpg" alt="Plated French dish">
            </div>
        </section>

        <!-- SIGNATURE CREATIONS -->
        <section class="menu-cards container">
            <div class="menu-cards-header">
                <div>
                    <span class="section-label">Menu</span>
                    <h2>Signature Creations</h2>
                </div>
                <p style="color: var(--text-muted); font-size: 0.9rem;">View our full seasonal menu, rotating with nature<br>to ensure absolute peak flavor profiles.</p>
            </div>
            
            <div class="cards-grid">
                <?php if (empty($signatureDishes)): ?>
                    <p style="color: var(--text-muted);">No signature creations found. Add some from your admin dashboard!</p>
                <?php else: ?>
                    <?php foreach ($signatureDishes as $dish): ?>
                        <div class="card">
                            <?php if (!empty($dish['image_url'])): ?>
                                <img src="<?= htmlspecialchars($dish['image_url']) ?>" alt="<?= htmlspecialchars($dish['name']) ?>">
                            <?php endif; ?>
                            <div class="card-title-row">
                                <h3><?= htmlspecialchars($dish['name']) ?></h3>
                                <span class="card-price">$<?= number_format($dish['price'], 2) ?></span>
                            </div>
                            <p><?= htmlspecialchars($dish['description']) ?></p>
                            <a href="dish.php?id=<?= $dish['id'] ?>" style="color: var(--text-muted); font-size: 0.8rem; text-decoration: none; text-transform: uppercase; letter-spacing: 1px;">VIEW DETAILS &gt;</a>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>

            <!-- NEW: Button to full menu -->
            <div style="text-align: center; margin-top: 3.5rem;">
                <a href="menu.php" class="btn btn-secondary">View Full Menu</a>
            </div>
            
        </section>

        <!-- QUOTE SECTION -->
        <section class="quote-section">
            <h2>"Between shadow and light, the palate discovers what the eye was never meant to notice."</h2>
            <span class="section-label">— Chef Gustave Laurent</span>
        </section>

        <!-- CHEF SECTION -->
        <section class="chef container">
            <img src="../img/chef.jpg" alt="Chef Gustave Laurent" class="chef-img">
            <div>
                <span class="section-label">The Master</span>
                <h2>Chef Gustave Laurent</h2>
                <p>With a philosophy rooted in classical French techniques and elevated by modern aesthetics, Chef Gustave Laurent brings decades of mastery to every dish.</p>
                <p style="color: var(--text-muted); margin-top: 1rem;">"Precision is not just an action, it is a state of mind. Every cut, every reduction, every plating decision is an intentional conversation with the ingredients, demanding the utmost respect."</p>
                
                <div class="chef-stats">
                    <div class="stat">
                        <h4>25 Yrs</h4>
                        <p>Culinary Experience</p>
                    </div>
                    <div class="stat">
                        <h4>03</h4>
                        <p>Michelin Stars</p>
                    </div>
                    <div class="stat">
                        <h4>100%</h4>
                        <p>Dedication</p>
                    </div>
                </div>
            </div>
        </section>
    </main>

<?php
// 2. Save the captured content into the variable
$page_content = ob_get_clean();

// 3. Define the page details
$current_page = "home"; 
$page_title = "Lumière | Fine Dining";
$page_css = "../css/home.css";

// 4. Load the layout
include "layout.php";
?>