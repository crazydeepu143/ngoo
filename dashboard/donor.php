<?php
require_once '../config/database.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'donor') {
    header("Location: ../public/login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Donor Dashboard - Helping Hand NGO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h3>Donor Portal</h3>
            <ul>
                <li><a href="#overview">Overview</a></li>
                <li><a href="#donations">My Donations</a></li>
                <li><a href="#impact">Impact Tracker</a></li>
                <li><a href="#recurring">Recurring Donations</a></li>
                <li><a href="../public/logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>Welcome, <?php echo $_SESSION['fullname']; ?>! 👋</h1>
            <p>Thank you for being a generous donor. Your support transforms lives.</p>
            
            <div class="dashboard-cards">
                <div class="card">
                    <h3>💰 Total Donated</h3>
                    <p class="amount">$5,000</p>
                </div>
                <div class="card">
                    <h3>🎯 Lives Impacted</h3>
                    <p class="amount">250+</p>
                </div>
                <div class="card">
                    <h3>🌟 Donor Rank</h3>
                    <p class="amount">Gold Tier</p>
                </div>
            </div>
            
            <div class="donation-section">
                <h2>Make a Donation</h2>
                <form class="donation-form">
                    <input type="number" placeholder="Amount ($)" required>
                    <select>
                        <option>One-time</option>
                        <option>Monthly</option>
                        <option>Yearly</option>
                    </select>
                    <button type="submit" class="btn btn-primary">Donate Now</button>
                </form>
            </div>
        </div>
    </div>
</body>
</html>