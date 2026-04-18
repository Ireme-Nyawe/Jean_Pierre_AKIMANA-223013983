<?php
require_once 'config.php';
$message = '';
$errors = [];
$values = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'location' => '',
    'message' => ''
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
    if ($values['location'] === '') {
        $errors[] = 'Location is required.';
    }
    if ($values['message'] === '') {
        $errors[] = 'Message is required.';
    }

    if (empty($errors)) {
        $stmt = mysqli_prepare($conn, "INSERT INTO contact_messages (full_name, email, phone, location, message) VALUES (?, ?, ?, ?, ?)");
        mysqli_stmt_bind_param(
            $stmt,
            'sssss',
            $values['name'],
            $values['email'],
            $values['phone'],
            $values['location'],
            $values['message']
        );

        if (mysqli_stmt_execute($stmt)) {
            $message = 'Your message was sent successfully.';
            foreach ($values as $key => $value) {
                $values[$key] = '';
            }
        } else {
            $errors[] = 'Unable to save your message. Please try again.';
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
    <title>Contact AKIMANA-XYZ Hotel</title>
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

        <section class="hero hero-contact">
            <div class="hero-content">
                <span class="page-meta">Contact Us</span>
                <h1>Reach Out to AKIMANA-XYZ Hotel</h1>
                <p>Have a question or want to place a reservation? Send us a message and we will get back to you shortly.</p>
            </div>
        </section>

        <section class="contact-layout">
            <article class="contact-card">
                <h3>Guest Support</h3>
                <p>Phone: +250 788 123 456</p>
                <p>Email: hello@AKIMANAhotel.com</p>
                <p>Address: 123 Hotel Street, Kigali</p>
                <p>We are happy to help with reservations, room requests, catering orders, and special celebrations.</p>
            </article>

            <article class="contact-card">
                <?php if (!empty($message)): ?>
                    <div class="notification success"><?= $message ?></div>
                <?php endif; ?>
                <?php if (!empty($errors)): ?>
                    <div class="notification error"><?= htmlspecialchars(implode(' ', $errors), ENT_QUOTES) ?></div>
                <?php endif; ?>
                <h3>Send Us a Message</h3>
                <form id="contactForm" action="contact.php" method="post">
                    <label for="name">Full Name:</label>
                    <input type="text" id="name" name="name" required value="<?= old('name') ?>">

                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required value="<?= old('email') ?>">

                    <label for="phone">Phone:</label>
                    <input type="tel" id="phone" name="phone" required value="<?= old('phone') ?>">

                    <label for="location">Location:</label>
                    <input type="text" id="location" name="location" required value="<?= old('location') ?>">

                    <label for="message">Message:</label>
                    <textarea id="message" name="message" required><?= old('message') ?></textarea>

                    <input type="submit" value="Submit">
                </form>
            </article>
        </section>
    </div>

    <footer class="site-footer">AKIMANA — Copyright &copy; 2026</footer>
    <script src="script.js"></script>
</body>
</html>
