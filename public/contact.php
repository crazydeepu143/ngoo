<?php require_once '../config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us - Helping Hand NGO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <nav class="navbar">
        <div class="container">
            <h1 class="logo">❤️ Helping Hand NGO</h1>
            <ul class="nav-links">
                <li><a href="index.php">Home</a></li>
                <li><a href="about.php">About</a></li>
                <li><a href="contact.php">Contact</a></li>
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li><a href="../dashboard/<?php echo $_SESSION['role']; ?>.php">Dashboard</a></li>
                    <li><a href="logout.php">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php">Login</a></li>
                    <li><a href="signup.php">Signup</a></li>
                <?php endif; ?>
            </ul>
        </div>
    </nav>

    <div class="container">
        <div class="contact-wrapper">
            <div class="contact-info">
                <h2>Get in Touch</h2>
                <p><strong>📍 Address:</strong> 123 Charity Street, Kindness City, 12345</p>
                <p><strong>📞 Phone:</strong> +1 234 567 8900</p>
                <p><strong>✉️ Email:</strong> info@helpinghandngo.org</p>
                <p><strong>🕒 Office Hours:</strong> Monday - Friday, 9 AM - 6 PM</p>
            </div>
            
            <div class="contact-form">
                <h2>Send us a Message</h2>
                <?php
                if ($_SERVER['REQUEST_METHOD'] == 'POST') {
                    echo '<div class="success">Thank you! We\'ll get back to you soon.</div>';
                }
                ?>
                <form method="POST">
                    <input type="text" name="name" placeholder="Your Name" required>
                    <input type="email" name="email" placeholder="Your Email" required>
                    <textarea name="message" rows="5" placeholder="Your Message" required></textarea>
                    <button type="submit" class="btn btn-primary">Send Message</button>
                </form>
            </div>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Helping Hand NGO. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>