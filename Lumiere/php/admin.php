<?php
session_start();

// If you don't have the VIP pass, kicks you back to the login page
if (empty($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit;
}

// Connect to the database
require_once 'connection.php';

// 1. Fetch all reservations (Order by closest date first)
$resStmt = $pdo->query("SELECT * FROM reservations ORDER BY res_date ASC, res_time ASC");
$reservations = $resStmt->fetchAll(PDO::FETCH_ASSOC);

// 2. Fetch all dishes (Join with categories so we see the category name)
$dishStmt = $pdo->query("
    SELECT dishes.*, categories.name AS category_name 
    FROM dishes 
    LEFT JOIN categories ON dishes.category_id = categories.id 
    ORDER BY categories.id ASC, dishes.id ASC
");
$dishes = $dishStmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumière | Admin Dashboard</title>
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
        }

        h1, h2 { font-family: var(--font-heading); font-weight: 400; }
        
        .admin-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border-bottom: 1px solid #333;
            padding-bottom: 1rem;
            margin-bottom: 2rem;
        }

        .admin-header h1 { color: var(--accent-gold); margin: 0; }

        .btn {
            background-color: var(--accent-gold);
            color: #000;
            padding: 0.6rem 1.2rem;
            text-decoration: none;
            font-size: 0.8rem;
            font-weight: bold;
            text-transform: uppercase;
            border-radius: 2px;
            border: 1px solid var(--accent-gold);
            cursor: pointer;
        }

        .btn-outline {
            background-color: transparent;
            color: var(--accent-gold);
        }

        .btn-outline:hover { background-color: var(--accent-gold); color: #000; }

        .dashboard-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 3rem;
        }

        .panel {
            background-color: var(--bg-card);
            border: 1px solid #222;
            padding: 1.5rem;
            border-radius: 4px;
        }

        .panel-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .panel-header h2 { margin: 0; font-size: 1.5rem; }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            text-align: left;
            padding: 1rem;
            border-bottom: 1px solid #222;
            font-size: 0.9rem;
        }

        th {
            color: var(--text-muted);
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 1px;
        }

        tr:hover { background-color: #1a1a1a; }

        .badge {
            background: #333;
            color: var(--text-light);
            padding: 0.2rem 0.5rem;
            font-size: 0.7rem;
            border-radius: 3px;
        }

        /* --- RESPONSIVE DASHBOARD FIXES --- */
        @media (max-width: 768px) {
            body {
                padding: 1rem;
            }

            /* Stack the top header and make buttons full width */
            .admin-header {
                flex-direction: column;
                gap: 1.5rem;
                align-items: stretch;
                text-align: center;
            }

            .admin-header div {
                display: flex;
                flex-direction: column;
                gap: 0.8rem;
            }

            .admin-header .btn {
                margin: 0 !important;
                text-align: center;
            }

            /* Stack panel headers (like the "Add New Dish" button) */
            .panel-header {
                flex-direction: column;
                align-items: stretch;
                gap: 1rem;
            }

            .panel-header h2 {
                text-align: center;
            }

            /* THE TABLE FIX: Horizontal scrolling */
            .panel {
                padding: 1rem;
                overflow-x: auto; /* Enables sideways swiping */
                -webkit-overflow-scrolling: touch; /* Smooth momentum scrolling on iOS */
            }

            table {
                min-width: 700px; /* Forces the table to stay wide so it doesn't squish the text */
            }
            
            th, td {
                padding: 0.8rem; /* Slightly tighter padding for smaller screens */
            }
        }
    </style>
</head>
<body>

    <header class="admin-header">
        <h1>Lumière Admin</h1>
        <div>
            <a href="home.php" class="btn btn-outline" style="margin-right: 0.5rem;">View Public Site &rarr;</a>
            <a href="logout.php" class="btn" style="background-color: #333; color: var(--text-light); border-color: #444;">Logout</a>
        </div>
    </header>

    <div class="dashboard-grid">
        
        <!-- RESERVATIONS PANEL -->
        <section class="panel">
            <div class="panel-header">
                <h2>Upcoming Reservations</h2>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Date & Time</th>
                        <th>Guest Name</th>
                        <th>Party</th>
                        <th>Contact</th>
                        <th>Special Requests</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($reservations)): ?>
                        <tr><td colspan="5" style="text-align: center; color: var(--text-muted);">No reservations found.</td></tr>
                    <?php else: ?>
                        <?php foreach ($reservations as $res): ?>
                        <tr>
                            <td>
                                <strong><?= date('M j, Y', strtotime($res['res_date'])) ?></strong><br>
                                <span style="color: var(--text-muted);"><?= htmlspecialchars($res['res_time']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($res['first_name'] . ' ' . $res['last_name']) ?></td>
                            <td><?= htmlspecialchars($res['guests']) ?> Guests</td>
                            <td>
                                <?= htmlspecialchars($res['phone']) ?><br>
                                <span style="color: var(--text-muted);"><?= htmlspecialchars($res['email']) ?></span>
                            </td>
                            <td><?= htmlspecialchars($res['requests'] ?: '-') ?></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </section>

        <!-- MENU MANAGEMENT PANEL -->
        <section class="panel">
            <div class="panel-header">
                <h2>Menu Items</h2>
                <a href="admin_edit_dish.php" class="btn">+ Add New Dish</a>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Dish Name</th>
                        <th>Category</th>
                        <th>Price</th>
                        <th>Badge</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($dishes as $dish): ?>
                    <tr>
                        <td><strong><?= htmlspecialchars($dish['name']) ?></strong></td>
                        <td><?= htmlspecialchars($dish['category_name']) ?></td>
                        <td>$<?= number_format($dish['price'], 2) ?></td>
                        <td>
                            <?php if ($dish['badge']): ?>
                                <span class="badge"><?= htmlspecialchars($dish['badge']) ?></span>
                            <?php else: ?>
                                <span style="color: var(--text-muted);">-</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <a href="admin_edit_dish.php?id=<?= $dish['id'] ?>" class="btn btn-outline" style="padding: 0.4rem 0.8rem; font-size: 0.7rem;">Edit</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </section>

    </div>

</body>
</html>