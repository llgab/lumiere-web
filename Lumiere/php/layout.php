<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= isset($page_title) ? htmlspecialchars($page_title) : 'Lumière | Fine Dining' ?></title>

    <!-- Global Layout CSS -->
    <link rel="stylesheet" href="../css/layout.css">

    <!-- Page-Specific CSS -->
    <?php if (isset($page_css)): ?>
        <link rel="stylesheet" href="<?= htmlspecialchars($page_css) ?>">
    <?php endif; ?>
</head>

<body>

    <!-- ========================================== -->
    <!-- GLOBAL NAVIGATION -->
    <!-- ========================================== -->

    <nav class="navbar">

        <div class="container nav-container">

            <!-- LOGO -->
            <a href="home.php" class="logo">Lumière</a>

            <!-- DESKTOP NAVIGATION -->
            <ul class="nav-links">

                <li>
                    <a href="home.php"
                       class="<?= (isset($current_page) && $current_page === 'home') ? 'active' : '' ?>">
                        Home
                    </a>
                </li>

                <li>
                    <a href="menu.php"
                       class="<?= (isset($current_page) && $current_page === 'menu') ? 'active' : '' ?>">
                        Menu
                    </a>
                </li>

                <li>
                    <a href="reservations.php"
                       class="<?= (isset($current_page) && $current_page === 'reservations') ? 'active' : '' ?>">
                        Reservations
                    </a>
                </li>

                <li>
                    <a href="about.php"
                       class="<?= (isset($current_page) && $current_page === 'about') ? 'active' : '' ?>">
                        About
                    </a>
                </li>

            </ul>

            <!-- MOBILE HAMBURGER -->
            <button
                class="hamburger"
                id="hamburger"
                type="button"
                aria-label="Open navigation menu"
                aria-expanded="false"
            >
                <span></span>
                <span></span>
                <span></span>
            </button>

        </div>


        <!-- MOBILE NAVIGATION -->

        <div class="mobile-menu" id="mobileMenu">

            <a href="home.php"
               class="<?= (isset($current_page) && $current_page === 'home') ? 'active' : '' ?>">
                Home
            </a>

            <a href="menu.php"
               class="<?= (isset($current_page) && $current_page === 'menu') ? 'active' : '' ?>">
                Menu
            </a>

            <a href="reservations.php"
               class="<?= (isset($current_page) && $current_page === 'reservations') ? 'active' : '' ?>">
                Reservations
            </a>

            <a href="about.php"
               class="<?= (isset($current_page) && $current_page === 'about') ? 'active' : '' ?>">
                About
            </a>

        </div>

    </nav>


    <!-- ========================================== -->
    <!-- PAGE SPECIFIC CONTENT -->
    <!-- ========================================== -->

    <?= $page_content ?? '' ?>


    <!-- ========================================== -->
    <!-- GLOBAL FOOTER -->
    <!-- ========================================== -->

    <footer>
        <div class="container">
            <div class="footer-grid">

                <!-- ABOUT -->
                <div class="footer-col">
                    <h3>Lumière</h3>
                    <p>
                        Where light and shadow meet in a wholly immersive,
                        minimalist dining experience shaped by contemporary
                        French cuisine.
                    </p>
                </div>

                <!-- LOCATION -->
                <div class="footer-col">
                    <span class="section-label">Location</span>
                    <p>123 Shadow Lane, Suite 4</p>
                    <p>New York, NY 10012</p>
                </div>

                <!-- HOURS -->
                <div class="footer-col">
                    <span class="section-label">Hours</span>
                    <p>Mon - Thu: 5pm - 10pm</p>
                    <p>Fri - Sat: 5pm - 11pm</p>
                    <p>Sun: Closed</p>
                </div>

                <!-- EXPLORE & CONNECT -->
                <div class="footer-col">
                    <span class="section-label">Explore</span>
                    <a href="home.php">Home</a>
                    <a href="menu.php">Menu</a>
                    <a href="about.php">About</a>
                    <a href="reservations.php">Reservations</a>

                    <span class="section-label" style="display: block; margin-top: 1.5rem;">Connect</span>
                    <a href="#">Instagram</a>
                    <a href="#">Facebook</a>
                </div>

            </div>

            <!-- FOOTER BOTTOM -->
            <div class="footer-bottom">
                <p>
                    <!-- Sneaky Admin Login -->
                    <a href="login.php" style="color: inherit; text-decoration: none;" title="">&copy;</a>
                    2026 Lumière Restaurant. All rights reserved. |
                    *This is a fictional concept website for educational/portfolio purposes only.*
                </p>
            </div>
        </div>
    </footer>


    <!-- ========================================== -->
    <!-- MOBILE NAVIGATION JAVASCRIPT -->
    <!-- ========================================== -->

    <script>

        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        hamburger.addEventListener('click', function () {

            // Open / close the menu
            mobileMenu.classList.toggle('open');

            // Check whether the menu is currently open
            const isOpen = mobileMenu.classList.contains('open');

            // Update accessibility attributes
            hamburger.setAttribute('aria-expanded', isOpen);

            hamburger.setAttribute(
                'aria-label',
                isOpen
                    ? 'Close navigation menu'
                    : 'Open navigation menu'
            );

        });

    </script>

</body>
</html>