<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Dashboard - MONALISA Hotel</title>
<link rel="stylesheet" href="style.css">
<style>
.dashboard-container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
}

.dashboard-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #000;
    color: white;
    padding: 20px;
    border-radius: 5px;
    margin-bottom: 30px;
}

.dashboard-header h2 {
    margin: 0;
}

.dashboard-header a {
    background: red;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    transition: 0.3s;
}

.dashboard-header a:hover {
    background: darkred;
}

.section-title {
    background: #333;
    color: white;
    padding: 15px;
    border-radius: 5px;
    margin-top: 30px;
    margin-bottom: 15px;
}

table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    margin-bottom: 30px;
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
}

table th {
    background: #000;
    color: white;
    padding: 12px;
    text-align: left;
}

table td {
    padding: 12px;
    border-bottom: 1px solid #ddd;
}

table tr:hover {
    background: #f5f5f5;
}

.no-data {
    background: #f4f4f4;
    padding: 20px;
    text-align: center;
    border-radius: 5px;
    color: #666;
}

.stats {
    display: flex;
    gap: 20px;
    margin-bottom: 30px;
}

.stat-card {
    background: white;
    padding: 20px;
    border-radius: 5px;
    box-shadow: 0 0 5px rgba(0,0,0,0.1);
    flex: 1;
    text-align: center;
}

.stat-card h3 {
    margin: 0;
    color: red;
    font-size: 32px;
}

.stat-card p {
    margin: 5px 0 0 0;
    color: #666;
}

.header-buttons {
    display: flex;
    gap: 10px;
}

.header-buttons a {
    background: red;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    transition: 0.3s;
    font-size: 14px;
}

.header-buttons a:hover {
    background: darkred;
}

.admin-info {
    color: white;
    font-size: 14px;
    margin-right: 20px;
}

</style>
</head>
<body>

<div class="dashboard-container">
    <div class="dashboard-header">
        <div>
            <h2>Admin Dashboard</h2>
            <?php if (isset($_SESSION['admin_name'])) { ?>
                <div class="admin-info">👤 Logged in as: <strong><?php echo htmlspecialchars($_SESSION['admin_name']); ?></strong></div>
            <?php } ?>
        </div>
        <div class="header-buttons">
            <a href="manage_admins.php">👥 Manage Admins</a>
            <a href="logout.php">Logout</a>
        </div>
    </div>

    <!-- Statistics -->
    <div class="stats">
        <div class="stat-card">
            <h3><?php 
                $result = $conn->query("SELECT COUNT(*) as count FROM orders");
                $row = $result->fetch_assoc();
                echo $row['count'];
            ?></h3>
            <p>Total Orders</p>
        </div>
        <div class="stat-card">
            <h3><?php 
                $result = $conn->query("SELECT COUNT(*) as count FROM contact");
                $row = $result->fetch_assoc();
                echo $row['count'];
            ?></h3>
            <p>Total Contacts</p>
        </div>
    </div>

    <!-- Orders Section -->
    <h2 class="section-title">📦 Customer Orders</h2>
    <?php
    $result = $conn->query("SELECT * FROM orders ORDER BY date DESC");
    
    if ($result->num_rows > 0) {
    ?>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Menu Item</th>
                <th>Address</th>
                <th>Order Date</th>
            </tr>
            <?php
            while($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['menu']); ?></td>
                <td><?php echo htmlspecialchars($row['address']); ?></td>
                <td><?php echo htmlspecialchars($row['date']); ?></td>
            </tr>
            <?php
            }
            ?>
        </table>
    <?php
    } else {
        echo "<div class='no-data'>No orders yet</div>";
    }
    ?>

    <!-- Contacts Section -->
    <h2 class="section-title">💬 Customer Contacts</h2>
    <?php
    $result = $conn->query("SELECT * FROM contact ORDER BY id DESC");
    
    if ($result->num_rows > 0) {
    ?>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Location</th>
                <th>Message</th>
            </tr>
            <?php
            while($row = $result->fetch_assoc()) {
            ?>
            <tr>
                <td><?php echo htmlspecialchars($row['name']); ?></td>
                <td><?php echo htmlspecialchars($row['email']); ?></td>
                <td><?php echo htmlspecialchars($row['phone']); ?></td>
                <td><?php echo htmlspecialchars($row['location']); ?></td>
                <td><?php echo htmlspecialchars($row['message']); ?></td>
            </tr>
            <?php
            }
            ?>
        </table>
    <?php
    } else {
        echo "<div class='no-data'>No contact messages yet</div>";
    }
    ?>

</div>

</body>
</html>