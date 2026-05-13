<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>UniRide | University Bus System</title>
    <!-- Linking the custom Orange/Dark Gray theme -->
    <link rel="stylesheet" href="../assets/css/style.css">
    <style>
        /* Navigation Specific Styles */
        nav {
            background: var(--dark);
            padding: 1rem 5%;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        nav .brand {
            color: var(--primary);
            font-size: 1.5rem;
            font-weight: bold;
            text-decoration: none;
            letter-spacing: 1px;
        }
        nav ul {
            list-style: none;
            display: flex;
            margin: 0;
            padding: 0;
            align-items: center;
        }
        nav ul li {
            margin-left: 25px;
        }
        nav ul li a {
            color: #ecf0f1;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.95rem;
            transition: color 0.3s;
        }
        nav ul li a:hover {
            color: var(--primary);
        }
        .logout-btn {
            background: #c0392b;
            padding: 7px 15px;
            border-radius: 4px;
            color: white !important;
        }
        .logout-btn:hover {
            background: #e74c3c;
        }
        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .role-badge {
            font-size: 0.7rem;
            background: #444;
            padding: 2px 8px;
            border-radius: 10px;
            vertical-align: middle;
            margin-left: 5px;
            text-transform: uppercase;
        }
    </style>
</head>
<body>

<nav>
    <a href="dashboard.php" class="brand">UniRide</a>
    <ul>
        <?php if (isset($_SESSION['user_id'])): ?>
            <li><a href="dashboard.php">Dashboard</a></li>

            <?php if ($_SESSION['role'] === 'student'): ?>
                <!-- Student Only Links -->
                <li><a href="student_booking.php">Book Ride</a></li>
                <li><a href="student_wallet.php">My Wallet</a></li>
            <?php endif; ?>

            <?php if ($_SESSION['role'] === 'admin'): ?>
                <!-- Admin Only Links -->
                <li><a href="admin_routes.php">Routes</a></li>
                <li><a href="admin_stats.php">Analytics</a></li>
                <li><a href="admin_wallet_topup.php">Top-up Credits</a></li>
            <?php endif; ?>

            <li>
                <a href="../logout.php" class="logout-btn">Logout</a>
            </li>
        <?php else: ?>
            <li><a href="login.php">Login</a></li>
            <li><a href="register.php">Register</a></li>
        <?php endif; ?>
    </ul>
</nav>

<div class="container">