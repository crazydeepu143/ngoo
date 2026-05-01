<?php
require_once '../config/database.php';
if(!isset($_SESSION['user_id']) || $_SESSION['role'] != 'admin') {
    header("Location: ../public/login.php");
    exit();
}

// Fetch all users
$stmt = $pdo->query("SELECT * FROM users ORDER BY created_at DESC");
$users = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard - Helping Hand NGO</title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <div class="dashboard-container">
        <div class="sidebar">
            <h3>Admin Portal</h3>
            <ul>
                <li><a href="#overview">Overview</a></li>
                <li><a href="#users">Manage Users</a></li>
                <li><a href="#donations">Donations Report</a></li>
                <li><a href="#events">Manage Events</a></li>
                <li><a href="../public/logout.php">Logout</a></li>
            </ul>
        </div>
        <div class="main-content">
            <h1>Welcome, Admin <?php echo $_SESSION['fullname']; ?>! 🔧</h1>
            
            <div class="dashboard-cards">
                <div class="card">
                    <h3>👥 Total Users</h3>
                    <p class="amount"><?php echo count($users); ?></p>
                </div>
                <div class="card">
                    <h3>💰 Total Donations</h3>
                    <p class="amount">$25,000</p>
                </div>
                <div class="card">
                    <h3>📊 Active Projects</h3>
                    <p class="amount">8</p>
                </div>
            </div>
            
            <div class="users-table">
                <h2>User Management</h2>
                <table border="1">
                    <thead>
                        <tr><th>ID</th><th>Name</th><th>Email</th><th>Role</th><th>Joined</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $user): ?>
                        <tr>
                            <td><?php echo $user['id']; ?></td>
                            <td><?php echo $user['fullname']; ?></td>
                            <td><?php echo $user['email']; ?></td>
                            <td><?php echo $user['role']; ?></td>
                            <td><?php echo $user['created_at']; ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>