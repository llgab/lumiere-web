<?php
// Enable error reporting for debugging
ini_set('display_errors', 1);
error_reporting(E_ALL);

session_start();

$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    // Note: For a live site, you'll eventually want to hash this instead of using plain text!
    $admin_password = '123'; 

    if ($password === $admin_password) {
        $_SESSION['admin_logged_in'] = true;
        header("Location: admin.php");
        exit;
    } else {
        $error = "Incorrect password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lumière | Admin Login</title>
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
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
            padding: 1rem; /* Prevents box from touching screen edges */
            box-sizing: border-box;
        }
        .login-box {
            background-color: var(--bg-card);
            border: 1px solid #333;
            padding: 3rem;
            width: 100%;
            max-width: 400px;
            text-align: center;
            box-sizing: border-box;
        }
        h1 { 
            font-family: var(--font-heading); 
            color: var(--accent-gold); 
            margin-bottom: 2rem; 
        }
        input {
            width: 100%;
            padding: 1rem;
            margin-bottom: 1.5rem;
            background: var(--bg-color);
            border: 1px solid #333;
            color: white;
            box-sizing: border-box;
            outline: none;
            transition: border-color 0.3s ease;
        }
        input:focus {
            border-color: var(--accent-gold);
        }
        .btn {
            width: 100%;
            background-color: var(--accent-gold);
            color: #000;
            padding: 1rem;
            border: none;
            font-weight: bold;
            text-transform: uppercase;
            cursor: pointer;
            box-sizing: border-box;
            text-decoration: none;
            display: inline-block;
            font-size: 0.9rem;
            transition: background-color 0.3s ease;
        }
        .btn:hover {
            background-color: #e0b467;
        }
        .btn-outline {
            background-color: transparent;
            color: var(--text-muted);
            border: 1px solid #333;
            margin-top: 1rem;
        }
        .btn-outline:hover {
            color: var(--text-light);
            border-color: var(--accent-gold);
        }
        .error { 
            color: #ff4444; 
            margin-bottom: 1rem; 
            font-size: 0.9rem; 
        }

        /* --- RESPONSIVE FIXES --- */
        @media (max-width: 480px) {
            .login-box {
                padding: 2.5rem 1.5rem;
            }
            h1 {
                font-size: 1.8rem;
                margin-bottom: 1.5rem;
            }
            input, .btn {
                padding: 0.8rem;
            }
        }
    </style>
</head>
<body>

    <div class="login-box">
        <h1>Lumière Admin</h1>
        <?php if ($error): ?>
            <div class="error"><?= $error ?></div>
        <?php endif; ?>
        <form method="POST">
            <input type="password" name="password" placeholder="Enter Admin Password" required>
            <button type="submit" class="btn">Access Dashboard</button>
        </form>
        <a href="home.php" class="btn btn-outline">Return to Home</a>
    </div>

</body>
</html>