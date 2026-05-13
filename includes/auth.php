<?php
// includes/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function checkLogin() {
    if (!isset($_SESSION['user_id'])) {
        header("Location: login.php");
        exit();
    }
}

function checkAdmin() {
    if ($_SESSION['role'] !== 'admin') {
        header("Location: dashboard.php?error=unauthorized");
        exit();
    }
}

function checkStudent() {
    if ($_SESSION['role'] !== 'student') {
        header("Location: dashboard.php?error=unauthorized");
        exit();
    }
}
?>