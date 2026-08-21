<?php
// Connect to the database
require_once 'connection.php';

$successMessage = '';

// Check if the form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect form data securely
    $date = $_POST['res-date'] ?? '';
    $time = $_POST['res-time'] ?? '';
    $guests = $_POST['res-guests'] ?? '';
    $first_name = $_POST['first-name'] ?? '';
    $last_name = $_POST['last-name'] ?? '';
    $email = $_POST['email'] ?? '';
    $phone = $_POST['phone'] ?? '';
    $requests = $_POST['requests'] ?? '';

    // Only insert if the required fields aren't empty
    if ($date && $time && $guests && $first_name && $last_name && $email && $phone) {
        $stmt = $pdo->prepare("INSERT INTO reservations (res_date, res_time, guests, first_name, last_name, email, phone, requests) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$date, $time, $guests, $first_name, $last_name, $email, $phone, $requests])) {
            $successMessage = "Thank you, " . htmlspecialchars($first_name) . ". Your sanctuary is secured for " . date('F j, Y', strtotime($date)) . " at " . htmlspecialchars($time) . ".";
        }
    }
}

// 1. Start capturing the content
ob_start();
?>

    <main>
        <!-- HERO SECTION -->
        <header class="hero-reservations text-center">
            <div class="container">
                <span class="section-label">Join Us</span>
                <h1>Reserve Your Experience</h1>
                <p class="hero-subtitle">Reservations are highly recommended to ensure a seamless and fully immersive dining experience.</p>
            </div>
        </header>

        <!-- RESERVATION FORM SECTION -->
        <section class="reservation-section container">
            
            <?php if ($successMessage): ?>
                <!-- SUCCESS MESSAGE (Shows only after submission) -->
                <div class="form-wrapper text-center" style="border-color: var(--accent-gold);">
                    <h3 class="form-section-title" style="border:none;">Reservation Confirmed</h3>
                    <p style="color: var(--text-light); font-size: 1.1rem; line-height: 1.8;"><?= $successMessage ?></p>
                    <p class="terms-text mt-3">A confirmation has been sent to your email.</p>
                    <a href="home.php" class="btn">Return Home</a>
                </div>
            <?php else: ?>
                <!-- THE FORM (Shows normally) -->
                <div class="form-wrapper">
                    <form action="reservations.php" method="POST" class="reservation-form">
                        
                        <h3 class="form-section-title">01. The Details</h3>
                        <div class="form-grid-3">
                            <div class="form-group">
                                <label for="res-date">Date</label>
                                <input type="date" id="res-date" name="res-date" required>
                            </div>
                            <div class="form-group">
                                <label for="res-time">Time</label>
                                <select id="res-time" name="res-time" required>
                                    <option value="" disabled selected>Select a time</option>
                                    <option value="17:00">5:00 PM</option>
                                    <option value="17:30">5:30 PM</option>
                                    <option value="18:00">6:00 PM</option>
                                    <option value="18:30">6:30 PM</option>
                                    <option value="19:00">7:00 PM</option>
                                    <option value="19:30">7:30 PM</option>
                                    <option value="20:00">8:00 PM</option>
                                    <option value="20:30">8:30 PM</option>
                                    <option value="21:00">9:00 PM</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="res-guests">Guests</label>
                                <select id="res-guests" name="res-guests" required>
                                    <option value="" disabled selected>Select guests</option>
                                    <option value="1">1 Guest</option>
                                    <option value="2">2 Guests</option>
                                    <option value="3">3 Guests</option>
                                    <option value="4">4 Guests</option>
                                    <option value="5+">5+ (Call Us)</option>
                                </select>
                            </div>
                        </div>

                        <h3 class="form-section-title">02. Guest Information</h3>
                        <div class="form-grid-2">
                            <div class="form-group">
                                <label for="first-name">First Name</label>
                                <input type="text" id="first-name" name="first-name" required>
                            </div>
                            <div class="form-group">
                                <label for="last-name">Last Name</label>
                                <input type="text" id="last-name" name="last-name" required>
                            </div>
                            <div class="form-group">
                                <label for="email">Email Address</label>
                                <input type="email" id="email" name="email" required>
                            </div>
                            <div class="form-group">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" required>
                            </div>
                        </div>

                        <div class="form-group" style="margin-bottom: 2rem;">
                            <label for="requests">Special Requests / Allergies</label>
                            <textarea id="requests" name="requests" rows="4"></textarea>
                        </div>

                        <div class="confirmation-section">
                            <button type="submit" class="btn-submit">Confirm Reservation</button>
                        </div>
                    </form>
                </div>
            <?php endif; ?>

        </section>
    </main>

<?php
// 2. Save the captured content into the variable
$page_content = ob_get_clean();

// 3. Define the page details
$current_page = "reservations"; 
$page_title = "Lumière | Reservations";
$page_css = "../css/reservations.css"; 

// 4. Load the layout
include "layout.php";
?>