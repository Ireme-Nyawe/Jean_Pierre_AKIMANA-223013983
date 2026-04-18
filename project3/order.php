<?php
require_once 'config.php';
$message = '';
$errors = [];
$values = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'address' => '',
    'menu_item' => '',
    'order_date' => ''
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($values as $key => $value) {
        $values[$key] = trim($_POST[$key] ?? '');
    }

    if ($values['name'] === '') {
        $errors[] = 'Full name is required.';
    }
    if ($values['email'] === '' || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'A valid email is required.';
    }
    if ($values['phone'] === '') {
        $errors[] = 'Phone number is required.';
    }
    if ($values['address'] === '') {
        $errors[] = 'Address is required.';
    }
    if ($values['menu_item'] === '') {
        $errors[] = 'Please select a menu item.';
    }
    if ($values['order_date'] === '') {
        $errors[] = 'Order date is required.';
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO hotel_orders (full_name, email, phone, menu_item, address, order_date) VALUES (?, ?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param(
            $stmt,
            'ssssss',
            $values['name'],
            $values['email'],
            $values['phone'],
            $values['menu_item'],
            $values['address'],
            $values['order_date']
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = 'Your order was submitted successfully.';
            foreach ($values as $key => $value) {
                $values[$key] = '';
            }
        } else {
            $errors[] = 'Unable to save your order. Please try again.';
        }

        mysqli_stmt_close($stmt);
    }
}

function old($key)
{
    global $values;
    return htmlspecialchars($values[$key] ?? '', ENT_QUOTES);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Order | AKIMANA-XYZ Hotel</title>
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
                <span class="page-meta">Order</span>
                <h1>Place Your Order Quickly</h1>
                <p>Select your favorite item, add your details, and we will prepare it fresh for pick-up or delivery.</p>
            </div>
        </section>

        <section class="intro">
            <p>Ready to order? Fill out the form below to send us your request. We will confirm your order and contact you shortly.</p>
        </section>

        <section class="content-section">
            <?php if (!empty($message)): ?>
                <div class="notification success"><?= $message ?></div>
            <?php endif; ?>
            <?php if (!empty($errors)): ?>
                <div class="notification error"><?= htmlspecialchars(implode(' ', $errors), ENT_QUOTES) ?></div>
            <?php endif; ?>
            <form action="order.php" id="orderform" class="customer-order" method="post">
                <label for="name">Full Name:</label>
                <input type="text" id="name" name="name" required value="<?= old('name') ?>">

                <label for="email">Email:</label>
                <input type="email" id="email" name="email" required value="<?= old('email') ?>">

                <label for="phone">Phone Number:</label>
                <input type="tel" id="phone" name="phone" placeholder="0123456789" required value="<?= old('phone') ?>">

                <label for="address">Address:</label>
                <textarea id="address" name="address" required><?= old('address') ?></textarea>

                <label for="menu-item">Select Menu:</label>
                <select id="menu-item" name="menu_item" required>
                    <option value="">Select an item</option>
                    <option value="Chicken"<?= old('menu_item') === 'Chicken' ? ' selected' : '' ?>>Chicken</option>
                    <option value="Chips"<?= old('menu_item') === 'Chips' ? ' selected' : '' ?>>Chips</option>
                    <option value="Drinks"<?= old('menu_item') === 'Drinks' ? ' selected' : '' ?>>Drinks</option>
                    <option value="Fish"<?= old('menu_item') === 'Fish' ? ' selected' : '' ?>>Fish</option>
                    <option value="Juice"<?= old('menu_item') === 'Juice' ? ' selected' : '' ?>>Juice</option>
                </select>

                <label for="order_date">Date:</label>
                <input type="date" id="order_date" name="order_date" required value="<?= old('order_date') ?>">

                <input type="submit" value="Place Order">
            </form>
        </section>
    </div>

    <footer class="site-footer">AKIMANA — Copyright &copy; 2026</footer>
    <script src="script.js"></script>
</body>
</html>
