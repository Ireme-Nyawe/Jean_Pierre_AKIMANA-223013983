<?php
session_start();
$login_error = '';

if (isset($_SESSION['user']) && $_SESSION['user'] === 'admin') {
    header('Location: orders.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if ($username === 'admin' && $password === 'password123') {
        $_SESSION['user'] = 'admin';
        header('Location: orders.php');
        exit;
    }

    $login_error = 'Invalid username or password.';
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | AKIMANA-XYZ Hotel</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="main">
        <header class="site-header">
            <nav class="nav">
                <a href="page.html">Home</a>
                <a href="about.html">About Us</a>
                <a href="menu.html">Menu</a>
                <a href="order.php">Order</a>
                <a href="gallery.html">Gallery</a>
                <a href="contact.php">Contact Us</a>
                <a href="login.php">Login</a>
            </nav>
        </header>

        <section class="hero hero-order">
            <div class="hero-content">
                <span class="page-meta">Admin Login</span>
                <h1>Administrator Sign In</h1>
                <p>Enter your credentials to view customer orders.</p>
            </div>
        </section>

        <section class="content-section">
            <?php if ($login_error): ?>
                <div class="notification error"><?= htmlspecialchars($login_error, ENT_QUOTES) ?></div>
            <?php endif; ?>
            <form action="login.php" method="post" class="customer-order">
                <label for="username">Username:</label>
                <input type="text" id="username" name="username" required>

                <label for="password">Password:</label>
                <input type="password" id="password" name="password" required>

                <input type="submit" value="Login">
            </form>
        </section>
    </div>

    <footer class="site-footer">AKIMANA — Copyright &copy; 2026</footer>
</body>
</html>
