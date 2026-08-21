<?php
// Connect to the database
require_once 'connection.php';

// 1. Fetch categories for the filter buttons
$catStmt = $pdo->query("SELECT * FROM categories ORDER BY id ASC");
$categories = $catStmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Fetch all dishes and JOIN with the categories table to get the category name
$stmt = $pdo->query("
    SELECT dishes.*, categories.name AS category_name 
    FROM dishes 
    LEFT JOIN categories ON dishes.category_id = categories.id 
    ORDER BY dishes.id ASC
");
$dishes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Start capturing the content
ob_start();
?>

    <main>
        <!-- HERO SECTION -->
        <header class="hero-menu">
            <div class="container">
                <span class="section-label">MENU</span>
                <h1>The Seasonal Menu</h1>
                <p class="hero-subtitle">
                    Rooted in tradition, our seasonal dishes represent a distinct
                    intersection of refined French technique and pure, unadulterated
                    flavor, shaped by fire, time, and meticulous craftsmanship.
                </p>
            </div>
        </header>

        <!-- FILTER BAR -->
        <div class="filter-section container">
            <div class="filter-buttons">

                <!-- ALL BUTTON -->
                <button class="filter-btn active" data-filter="ALL">
                    ALL
                </button>

                <!-- SIGNATURE BUTTON -->
                <button class="filter-btn signature-filter" data-filter="SIGNATURE">
                    SIGNATURE
                </button>

                <!-- DYNAMICALLY GENERATE CATEGORY BUTTONS -->
                <?php foreach ($categories as $cat): ?>
                    <button 
                        class="filter-btn" 
                        data-filter="<?= htmlspecialchars($cat['name']) ?>"
                    >
                        <?= htmlspecialchars($cat['name']) ?>
                    </button>
                <?php endforeach; ?>

            </div>

            <!-- SEARCH -->
            <div class="search-box">
                <input 
                    type="text" 
                    id="searchInput" 
                    placeholder="Search dishes..."
                >
            </div>
        </div>

        <!-- MAIN CULINARY SELECTIONS -->
        <section class="menu-section container">
            <div class="section-header">
                <span class="section-label">THE MAIN EVENT</span>
                <h2>Culinary Selections</h2>
            </div>

            <div class="grid-3" id="menuGrid">

                <!-- PHP LOOP STARTS HERE -->
                <?php foreach ($dishes as $dish): 

                    // Category name
                    $catName = htmlspecialchars(
                        $dish['category_name'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    // Badge
                    $badge = htmlspecialchars(
                        $dish['badge'] ?? '',
                        ENT_QUOTES,
                        'UTF-8'
                    );

                    // Combine searchable information
                    $searchData = strtolower(
                        $dish['name'] . ' ' .
                        ($dish['ingredients'] ?? '') . ' ' .
                        ($dish['description'] ?? '')
                    );

                    // Escape search data for HTML attribute
                    $searchData = htmlspecialchars(
                        $searchData,
                        ENT_QUOTES,
                        'UTF-8'
                    );
                ?>

                    <!-- DISH CARD -->
                    <div 
                        class="card menu-item-card"
                        data-category="<?= $catName ?>"
                        data-badge="<?= $badge ?>"
                        data-search="<?= $searchData ?>"
                    >

                        <!-- IMAGE -->
                        <div class="card-img-wrapper">

                            <?php if (!empty($dish['badge'])): ?>
                                <span class="badge">
                                    <?= htmlspecialchars($dish['badge']) ?>
                                </span>
                            <?php endif; ?>

                            <img 
                                src="<?= htmlspecialchars($dish['image_url']) ?>" 
                                alt="<?= htmlspecialchars($dish['name']) ?>"
                            >

                        </div>

                        <!-- CONTENT -->
                        <div class="card-content">

                            <div class="card-header">
                                <h3>
                                    <?= htmlspecialchars($dish['name']) ?>
                                </h3>

                                <span class="price">
                                    $<?= number_format($dish['price'], 2) ?>
                                </span>
                            </div>

                            <p>
                                <?= htmlspecialchars($dish['description']) ?>
                            </p>

                            <div class="card-actions">
                                <a 
                                    href="dish.php?id=<?= $dish['id'] ?>" 
                                    class="view-details"
                                >
                                    VIEW DETAILS &gt;
                                </a>
                            </div>

                        </div>
                    </div>

                <?php endforeach; ?>
                <!-- PHP LOOP ENDS HERE -->

            </div>
        </section>
    </main>


    <!-- FILTER JAVASCRIPT -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {

        const filterBtns = document.querySelectorAll('.filter-btn');
        const searchInput = document.getElementById('searchInput');
        const cards = document.querySelectorAll('.menu-item-card');

        function filterMenu() {

            // Find the currently active filter
            const activeBtn = document.querySelector('.filter-btn.active');

            const activeCategory = activeBtn
                ? activeBtn.getAttribute('data-filter')
                : 'ALL';

            // Get search text
            const searchText = searchInput.value.toLowerCase();

            // Check every dish
            cards.forEach(card => {

                const cardCategory = card.getAttribute('data-category');
                const cardBadge = card.getAttribute('data-badge');
                const cardSearch = card.getAttribute('data-search');

                // Match normal category
                const matchesCategory =
                    activeCategory === 'ALL' ||
                    cardCategory === activeCategory;

                // Match signature category
                const matchesSignature =
                    activeCategory === 'SIGNATURE' &&
                    cardBadge === 'SIGNATURE';

                // Match search
                const matchesSearch =
                    cardSearch.includes(searchText);

                // Show if:
                // 1. ALL + search matches
                // 2. Normal category + search matches
                // 3. SIGNATURE + search matches
                const shouldShow =
                    (matchesCategory || matchesSignature) &&
                    matchesSearch;

                if (shouldShow) {
                    card.style.display = '';
                } else {
                    card.style.display = 'none';
                }

            });
        }


        // FILTER BUTTONS
        filterBtns.forEach(btn => {

            btn.addEventListener('click', () => {

                // Remove active state from all buttons
                filterBtns.forEach(b => {
                    b.classList.remove('active');
                });

                // Activate clicked button
                btn.classList.add('active');

                // Apply filter
                filterMenu();
            });

        });


        // SEARCH
        searchInput.addEventListener('input', filterMenu);

    });
    </script>


<?php
// Save the captured content into the variable
$page_content = ob_get_clean();

// Define the page details
$current_page = "menu";
$page_title = "Lumière | Menu";
$page_css = "../css/menu.css";

// Load the layout
include "layout.php";
?>