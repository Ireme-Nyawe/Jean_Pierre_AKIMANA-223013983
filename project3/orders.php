<?php
session_start();
if (empty($_SESSION['user']) || $_SESSION['user'] !== 'admin') {
    header('Location: login.php');
    exit;
}
require_once 'config.php';

$result = mysqli_query($conn, 'SELECT * FROM hotel_orders ORDER BY created_at DESC');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Orders | AKIMANA-XYZ Hotel</title>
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
                <a href="logout.php">Logout</a>
            </nav>
        </header>

        <section class="hero hero-order">
            <div class="hero-content">
                <span class="page-meta">Customer Orders</span>
                <h1>Customer Order Information</h1>
                <p>The data below is available only after logging in.</p>
            </div>
        </section>

        <section class="content-section">
            <div class="order-table">
                <table>
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Phone</th>
                        <th>Menu Item</th>
                        <th>Address</th>
                        <th>Date</th>
                        <th>Ordered At</th>
                    </tr>
                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['id'], ENT_QUOTES) ?></td>
                            <td><?= htmlspecialchars($row['full_name'], ENT_QUOTES) ?></td>
                            <td><?= htmlspecialchars($row['email'], ENT_QUOTES) ?></td>
                            <td><?= htmlspecialchars($row['phone'], ENT_QUOTES) ?></td>
                            <td><?= htmlspecialchars($row['menu_item'], ENT_QUOTES) ?></td>
                            <td><?= htmlspecialchars($row['address'], ENT_QUOTES) ?></td>
                            <td><?= htmlspecialchars($row['order_date'], ENT_QUOTES) ?></td>
                            <td><?= htmlspecialchars($row['created_at'], ENT_QUOTES) ?></td>
                        </tr>
                    <?php endwhile; ?>
                </table>
            </div>
        </section>
    </div>

    <footer class="site-footer">AKIMANA — Copyright &copy; 2026</footer>
</body>
</html>
