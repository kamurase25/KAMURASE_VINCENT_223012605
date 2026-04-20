<?php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $password = $_POST['password'];
    
    // Query the users table from database
    $result = $conn->query("SELECT * FROM users WHERE username='$username' AND status='active'");
    
    if ($result && $result->num_rows > 0) {
        $user = $result->fetch_assoc();
        
        // Verify password using MD5 (matches database storage)
        if (md5($password) == $user['password']) {
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_name'] = $user['full_name'];
            header('Location: dashboard.php');
            exit();
        } else {
            $error = "Invalid username or password!";
        }
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Admin Login - MONALISA Hotel</title>
<link rel="stylesheet" href="style.css">
<style>
.login-container {
    max-width: 400px;
    margin: 100px auto;
    background: #f4f4f4;
    padding: 30px;
    border-radius: 8px;
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
}
.login-container h2 {
    text-align: center;
    color: #333;
    margin-bottom: 30px;
}
.login-container form {
    display: flex;
    flex-direction: column;
}
.login-container input {
    padding: 12px;
    margin: 10px 0;
    border: 1px solid #ddd;
    border-radius: 5px;
    font-size: 14px;
}
.login-container button {
    background: red;
    color: white;
    padding: 12px;
    border: none;
    border-radius: 5px;
    cursor: pointer;
    font-weight: bold;
    margin-top: 10px;
    transition: 0.3s;
}
.login-container button:hover {
    background: darkred;
}
.error {
    color: red;
    text-align: center;
    margin: 10px 0;
    background: #ffe6e6;
    padding: 10px;
    border-radius: 5px;
}
</style>
</head>
<body>

<div class="login-container">
    <h2>Admin Login</h2>
    <?php if(isset($error)) { ?>
        <div class="error"><?php echo $error; ?></div>
    <?php } ?>
    <form action="login.php" method="POST">
        <input type="text" name="username" placeholder="Username" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>
    <p style="text-align:center; margin-top:20px;">
        <a href="index.html" style="color: red;">Back to Home</a>
    </p>
</div>

</body>
</html>