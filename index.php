<?php
session_start();
if (isset($_SESSION['user_id'])) {
    header("Location: pages/dashboard.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>UniRide | University Bus System</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="display: flex; align-items: center; justify-content: center; height: 100vh; background: var(--dark);">
    <div style="text-align: center; color: white;">
        <h1 style="font-size: 3rem; color: var(--primary);">UniRide</h1>
        <p>Fast, Digital, and Secure University Transit</p>
        <div style="margin-top: 20px;">
            <a href="pages/login.php" class="btn-primary" style="text-decoration: none; padding: 10px 40px;">Login</a>
            <p style="margin-top: 15px;"><a href="pages/register.php" style="color: #ccc;">Create an account</a></p>
        </div>
    </div>
</body>
</html>