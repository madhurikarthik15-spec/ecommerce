<?php
require_once '../config/config.php';
require_once '../includes/db.php';
require_once '../includes/session.php';
require_once '../includes/functions.php';

// If already logged in, redirect to dashboard
if (isAdminLoggedIn()) {
    redirect(ADMIN_URL . 'dashboard.php');
}

$error = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = sanitize($_POST['username']);
    $password = $_POST['password'];
    
    $stmt = $conn->prepare("SELECT * FROM admins WHERE (username = ? OR email = ?) AND status = 'active'");
    $stmt->execute([$username, $username]);
    $admin = $stmt->fetch();
    
    if ($admin && password_verify($password, $admin['password'])) {
        $_SESSION['admin_id'] = $admin['id'];
        $_SESSION['admin_username'] = $admin['username'];
        $_SESSION['admin_email'] = $admin['email'];
        $_SESSION['admin_role'] = $admin['role'];
        $_SESSION['last_activity'] = time();
        
        // Update last login
        $update = $conn->prepare("UPDATE admins SET last_login = NOW() WHERE id = ?");
        $update->execute([$admin['id']]);
        
        redirect(ADMIN_URL . 'dashboard.php');
    } else {
        $error = 'Invalid credentials or inactive account';
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Optional: basic styling -->
    <style>
        body {
            font-family: Arial, sans-serif;
            background:black
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .login-box {
            background: #fff;
            padding: 25px;
            margin: 0 auto;
            width: 320px;
            border-radius: 6px;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
            
            justify-content: center;
            align-items: center;
        }
        .login-box h2 {
            text-align: center;
            margin-bottom: 20px;
        }
        .login-box input {
            width: 50%;
            padding: 10px;
            margin: 10px 0;
            align-items:center;
            margin-left:20%
        }
        .login-box button {
            width: 30%;
            padding: 10px;
            background: #007bff;
            border: none;
            color: #fff;
            cursor: pointer;
            margin-left:30%
        }
        .error {
            color: red;
            text-align: center;
            margin-bottom: 10px;
        }
    </style>
</head>
<body style="background-color:black;">
<div class="log-in wrapper m-0">  
 <h1 style="color:yellow;text-align:center;">ZenMart</h1>     
 <h4 style="color:yellow;text-align:center;">"Welcome to Admin panel"</h4>

<div class="login-box col-md-4">
    <h2>Admin Login</h2>

    <!-- Error message -->
    <?php if (!empty($error)): ?>
        <div class="error"><?= htmlspecialchars($error) ?></div>
    <?php endif; ?>

    <form method="POST" autocomplete="off">
        <input type="text" name="username" placeholder="Username or Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button  btn btn-sm type="submit">Login</button>
    </form>
</div>
</div>

</body>
</html>
