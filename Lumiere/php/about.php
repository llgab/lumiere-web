<?php
// 1. Start capturing the content
ob_start();
?>

    <main>
        <!-- HERO SECTION -->
        <header class="hero-about text-center">
            <div class="container">
                <span class="section-label">Our Origins</span>
                <h1>The Lumière Story</h1>
            </div>
        </header>

        <!-- STORY SECTION -->
        <section class="story-section container">
            <div class="story-grid">
                <div class="story-text">
                    <h2>Born Between Light & Shadow</h2>
                    <p>Founded with a rebellious spirit against the noise of modern culinary trends, Lumière was conceived as a sanctuary. We wanted to create a space where the outside world fades, allowing the purest elements of nature to speak through carefully considered cuisine and an atmosphere of quiet refinement.</p>
                    <p>Our journey began in the classical kitchens of France, where Chef Gustave Laurent studied the foundations of French cuisine before bringing that meticulous, time-honored discipline into the heart of the city. At Lumière, traditional technique meets minimalist architecture, creating an intimate setting where light, shadow, and flavor exist in perfect balance.</p>
                </div>
                <div class="story-image">
                    <img src="../img/hero.jpg" alt="Lumière restaurant interior atmosphere">
                </div>
            </div>
        </section>

        <!-- PHILOSOPHY SECTION -->
        <section class="philosophy-section">
            <div class="container">
                <div class="section-header text-center">
                    <span class="section-label">Core Tenets</span>
                    <h2>Our Philosophy</h2>
                </div>
                <div class="philosophy-grid">
                    <div class="philosophy-card">
                        <h3>01. Subtraction</h3>
                        <p>We believe perfection is achieved not when there is nothing more to add, but when there is nothing left to take away. Every ingredient on the plate serves an absolute purpose.</p>
                    </div>
                    <div class="philosophy-card">
                        <h3>02. Technique & Restraint</h3>
                        <p>We honor the foundations of French cuisine through classical sauces, precise reductions, careful roasting, and patient preparation, allowing every ingredient to retain its own character.</p>
                    </div>
                    <div class="philosophy-card">
                        <h3>03. Presence</h3>
                        <p>By lowering the lights and removing visual distractions, we invite you to be entirely present. Here, you do not just eat; you listen to the textures, notice the aromas, and experience each moment.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- CHEF SECTION -->
        <section class="chef-section container">
            <div class="chef-grid">
                <div class="chef-image">
                    <img src="../img/chef.jpg" alt="Chef Gustave Laurent">
                </div>
                <div class="chef-text">
                    <span class="section-label">The Mastermind</span>
                    <h2>Chef Gustave Laurent</h2>
                    <h3 class="chef-title">Executive Chef & Founder</h3>
                    <p>With over two decades of experience spanning from the classical kitchens of Lyon and Paris to the avant-garde dining rooms of Europe, Chef Gustave Laurent views cooking as an architectural discipline. He approaches every dish as a structure of flavor, balancing acidity, richness, texture, and temperature with uncompromising precision.</p>
                    <blockquote class="chef-quote">
                        "Precision is not just an action, it is a state of mind. Every cut, every reduction, every plating decision is an intentional conversation with the ingredients, demanding the utmost respect."
                    </blockquote>
                    <span class="chef-signature-text" style="font-family: 'Brush Script MT', cursive; font-size: 2rem;">Chef Gustave Laurent</span>
                </div>
            </div>
        </section>

        <!-- GALLERY SECTION -->
        <section class="gallery-section container">
            <div class="section-header">
                <span class="section-label">Atmosphere</span>
                <h2>Captured Moments</h2>
            </div>
            <div class="gallery-grid">
                <!-- 1. Fixed square image -->
                <img src="../img/gal1.jpg" alt="Lumière dining room" class="gallery-img square">

                <!-- 2. Tall image -->
                <img src="../img/gal2.jpg" alt="Lumière restaurant interior" class="gallery-img tall">

                <!-- 3. Tall image -->
                <img src="../img/gal3.jpg" alt="Guests sharing a table at Lumière" class="gallery-img tall">

                <!-- 4. Wide image -->
                <img src="../img/gal4.jpg" alt="Lumière dining room at night" class="gallery-img wide">

                <!-- 5. Wide image -->
                <img src="../img/gal5.jpg" alt="Intimate dining atmosphere at Lumière" class="gallery-img wide">
            </div>
        </section>
    </main>

<?php
// 2. Save the captured content into the variable
$page_content = ob_get_clean();

// 3. Define the page details (this triggers the nav active state and sets the title/CSS)
$current_page = "about"; 
$page_title = "Lumière | About";
$page_css = "../css/about.css";

// 4. Load the layout
include "layout.php";
?>