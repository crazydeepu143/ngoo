<?php
require_once '../config/database.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'user') {
    header("Location: ../public/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>User Dashboard - Helping Hand NGO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h3>User Portal</h3>
            <ul>
                <li><a href="#overview">Overview</a></li>
                <li><a href="#volunteer">Volunteer Opportunities</a></li>
                <li><a href="#events">Upcoming Events</a></li>
                <li><a href="#resources">Resources</a></li>
                <li><a href="../public/logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>Welcome, <?php echo $_SESSION['fullname']; ?>! 🌟</h1>
            <p>Together we can make the world a better place.</p>
            
            <div class="dashboard-cards">
                <div class="card">
                    <h3>🤝 Volunteer Hours</h3>
                    <p class="amount">24 hrs</p>
                </div>
                <div class="card">
                    <h3>📅 Events Attended</h3>
                    <p class="amount">5</p>
                </div>
                <div class="card">
                    <h3>🏆 Badges Earned</h3>
                    <p class="amount">3</p>
                </div>
            </div>
            
            <div class="volunteer-section">
                <h2>Current Volunteer Opportunities</h2>
                <ul>
                    <li>📚 Teaching Program - Sat, 10 AM</li>
                    <li>🌳 Tree Plantation - Sun, 8 AM</li>
                    <li>🍲 Food Distribution - Weekdays</li>
                </ul>
            </div>
        </div>
    </div>
</body>
</html>