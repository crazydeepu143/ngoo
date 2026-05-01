<?php require_once '../config/database.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Helping Hand NGO - Home</title>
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

    <div class="hero">
        <div class="container">
            <h1>Making a Difference Together</h1>
            <p>Join us in creating positive change in communities worldwide</p>
            <a href="signup.php" class="btn btn-primary">Join Our Mission</a>
        </div>
    </div>

    <div class="container">
        <div class="features">
            <div class="feature-card">
                <h3>🎯 Our Mission</h3>
                <p>To empower communities through education, healthcare, and sustainable development.</p>
            </div>
            <div class="feature-card">
                <h3>🌍 Our Impact</h3>
                <p>Over 10,000 lives impacted across 50+ communities.</p>
            </div>
            <div class="feature-card">
                <h3>🤝 Get Involved</h3>
                <p>Volunteer, donate, or partner with us to make a difference.</p>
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