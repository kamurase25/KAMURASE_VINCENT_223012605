<?php
session_start();
include 'db.php';

// Check if user is logged in
if (!isset($_SESSION['admin_logged_in'])) {
    header('Location: login.php');
    exit();
}

$success_message = '';
$error_message = '';

// Handle adding new admin
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['action']) && $_POST['action'] == 'add_admin') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $email = trim($_POST['email']);
    $full_name = trim($_POST['full_name']);
    
    // Validation
    if (empty($username) || empty($password) || empty($email) || empty($full_name)) {
        $error_message = "All fields are required!";
    } elseif ($password !== $confirm_password) {
        $error_message = "Passwords do not match!";
    } elseif (strlen($password) < 6) {
        $error_message = "Password must be at least 6 characters!";
    } else {
        // Check if username already exists
        $check = $conn->query("SELECT id FROM users WHERE username='$username'");
        if ($check->num_rows > 0) {
            $error_message = "Username already exists!";
        } else {
            $hashed_password = md5($password);
            $query = "INSERT INTO users (username, password, email, full_name, role, status) 
                      VALUES ('$username', '$hashed_password', '$email', '$full_name', 'admin', 'active')";
            
            if ($conn->query($query)) {
                $success_message = "Admin user added successfully!";
            } else {
                $error_message = "Error adding admin user: " . $conn->error;
            }
        }
    }
}

// Handle deleting admin
if (isset($_GET['delete']) && $_GET['delete'] != $_SESSION['admin_id']) {
    $delete_id = $_GET['delete'];
    if ($conn->query("DELETE FROM users WHERE id=$delete_id")) {
        $success_message = "Admin user deleted successfully!";
    } else {
        $error_message = "Error deleting admin user!";
    }
}

// Handle status update
if (isset($_GET['toggle_status']) && $_GET['toggle_status'] != $_SESSION['admin_id']) {
    $toggle_id = $_GET['toggle_status'];
    $result = $conn->query("SELECT status FROM users WHERE id=$toggle_id");
    $user = $result->fetch_assoc();
    $new_status = ($user['status'] == 'active') ? 'inactive' : 'active';
    
    if ($conn->query("UPDATE users SET status='$new_status' WHERE id=$toggle_id")) {
        $success_message = "Admin status updated successfully!";
    }
}

// Get all admin users
$admins_result = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Manage Admin Users - MONALISA Hotel</title>
<link rel="stylesheet" href="style.css">
<style>
.manage-container {
    max-width: 1200px;
    margin: 20px auto;
    padding: 20px;
}

.header-section {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background: #000;
    color: white;
    padding: 20px;
    border-radius: 5px;
    margin-bottom: 30px;
}

.header-section h2 {
    margin: 0;
}

.back-btn {
    background: #666;
    color: white;
    padding: 10px 20px;
    text-decoration: none;
    border-radius: 5px;
    transition: 0.3s;
}

.back-btn:hover {
    background: #888;
}

.success-msg {
    background: #d4edda;
    color: #155724;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #c3e6cb;
}

.error-msg {
    background: #f8d7da;
    color: #721c24;
    padding: 15px;
    border-radius: 5px;
    margin-bottom: 20px;
    border: 1px solid #f5c6cb;
}

.form-section {
    background: white;
    padding: 25px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    margin-bottom: 30px;
}

.form-section h3 {
    color: #333;
    margin-top: 0;
}

.form-group {
    margin-bottom: 15px;
}

.form-group label {
    display: block;
    margin-bottom: 5px;
    font-weight: bold;
    color: #333;
}

.form-group input {
    width: 100%;
    padding: 10px;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
    box-sizing: border-box;
}

.form-group input:focus {
    outline: none;
    border-color: red;
    box-shadow: 0 0 5px rgba(255,0,0,0.3);
}

.form-buttons {
    display: flex;
    gap: 10px;
}

.submit-btn {
    background: red;
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.submit-btn:hover {
    background: darkred;
}

.reset-btn {
    background: #666;
    color: white;
    padding: 12px 25px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
}

.admins-table {
    background: white;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    overflow: hidden;
}

.admins-table h3 {
    background: #333;
    color: white;
    padding: 20px;
    margin: 0;
}

table {
    width: 100%;
    border-collapse: collapse;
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

.action-buttons {
    display: flex;
    gap: 5px;
}

.action-btn {
    padding: 6px 12px;
    text-decoration: none;
    border-radius: 3px;
    font-size: 12px;
    cursor: pointer;
    transition: 0.3s;
}

.toggle-btn {
    background: #ffc107;
    color: black;
}

.toggle-btn:hover {
    background: #e0a800;
}

.delete-btn {
    background: red;
    color: white;
}

.delete-btn:hover {
    background: darkred;
}

.status-badge {
    padding: 5px 10px;
    border-radius: 3px;
    font-size: 12px;
    font-weight: bold;
}

.status-active {
    background: #28a745;
    color: white;
}

.status-inactive {
    background: #6c757d;
    color: white;
}

.disabled-action {
    opacity: 0.5;
    cursor: not-allowed;
}

.two-column {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 15px;
}

@media (max-width: 600px) {
    .two-column {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
}
</style>
</head>
<body>

<div class="manage-container">
    <div class="header-section">
        <h2>Manage Admin Users</h2>
        <a href="dashboard.php" class="back-btn">← Back to Dashboard</a>
    </div>

    <?php if (!empty($success_message)) { ?>
        <div class="success-msg">✓ <?php echo $success_message; ?></div>
    <?php } ?>

    <?php if (!empty($error_message)) { ?>
        <div class="error-msg">✗ <?php echo $error_message; ?></div>
    <?php } ?>

    <!-- Add New Admin Form -->
    <div class="form-section">
        <h3>➕ Add New Admin User</h3>
        <form action="manage_admins.php" method="POST">
            <input type="hidden" name="action" value="add_admin">
            
            <div class="two-column">
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="email">Email:</label>
                    <input type="email" id="email" name="email" required>
                </div>
            </div>

            <div class="two-column">
                <div class="form-group">
                    <label for="full_name">Full Name:</label>
                    <input type="text" id="full_name" name="full_name" required>
                </div>
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required>
                </div>
            </div>

            <div class="form-group">
                <label for="confirm_password">Confirm Password:</label>
                <input type="password" id="confirm_password" name="confirm_password" required>
            </div>

            <div class="form-buttons">
                <button type="submit" class="submit-btn">Add Admin User</button>
                <button type="reset" class="reset-btn">Clear Form</button>
            </div>
        </form>
    </div>

    <!-- Admin Users List -->
    <div class="admins-table">
        <h3>👥 Registered Admin Users</h3>
        <?php
        if ($admins_result->num_rows > 0) {
        ?>
        <table>
            <tr>
                <th>Username</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Status</th>
                <th>Created Date</th>
                <th>Actions</th>
            </tr>
            <?php
            while ($admin = $admins_result->fetch_assoc()) {
                $is_current = ($admin['id'] == $_SESSION['admin_id']);
                $status_class = ($admin['status'] == 'active') ? 'status-active' : 'status-inactive';
                $status_text = ucfirst($admin['status']);
            ?>
            <tr>
                <td><?php echo htmlspecialchars($admin['username']); ?><?php echo $is_current ? ' <strong>(You)</strong>' : ''; ?></td>
                <td><?php echo htmlspecialchars($admin['full_name']); ?></td>
                <td><?php echo htmlspecialchars($admin['email']); ?></td>
                <td><span class="status-badge <?php echo $status_class; ?>"><?php echo $status_text; ?></span></td>
                <td><?php echo date('Y-m-d H:i', strtotime($admin['created_at'])); ?></td>
                <td>
                    <div class="action-buttons">
                        <?php if ($is_current) { ?>
                            <span class="disabled-action" title="Cannot modify your own account">⚙️ Manage</span>
                        <?php } else { ?>
                            <a href="manage_admins.php?toggle_status=<?php echo $admin['id']; ?>" class="action-btn toggle-btn">
                                <?php echo ($admin['status'] == 'active') ? 'Deactivate' : 'Activate'; ?>
                            </a>
                            <a href="manage_admins.php?delete=<?php echo $admin['id']; ?>" class="action-btn delete-btn" onclick="return confirm('Are you sure you want to delete this admin user?');">Delete</a>
                        <?php } ?>
                    </div>
                </td>
            </tr>
            <?php
            }
            ?>
        </table>
        <?php
        } else {
        ?>
        <p style="padding: 20px; text-align: center; color: #666;">No admin users found</p>
        <?php
        }
        ?>
    </div>

</div>

</body>
</html>