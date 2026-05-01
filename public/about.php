<?php require_once '../config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>About Us - Helping Hand NGO</title>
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
        <div class="about-section">
            <h1>About Helping Hand NGO</h1>
            <p>Founded in 2010, Helping Hand NGO has been at the forefront of social change, working tirelessly to create a better world for everyone.</p>
            
            <h2>Our Journey</h2>
            <p>What started as a small group of dedicated volunteers has grown into a nationwide movement with thousands of supporters.</p>
            
            <h2>Our Values</h2>
            <ul>
                <li><strong>Compassion:</strong> We believe in treating everyone with dignity and respect</li>
                <li><strong>Integrity:</strong> We operate with complete transparency and honesty</li>
                <li><strong>Innovation:</strong> We constantly seek new ways to solve old problems</li>
                <li><strong>Collaboration:</strong> We work together with communities, not for them</li>
            </ul>
        </div>
    </div>

    <footer>
        <div class="container">
            <p>&copy; 2024 Helping Hand NGO. All rights reserved.</p>
        </div>
    </footer>
</body>
</html>