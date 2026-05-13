<?php
// /includes/functions.php
session_start();

/**
 * Check if a student has enough balance
 */
function hasSufficientFunds($pdo, $student_id, $fare) {
    $stmt = $pdo->prepare("SELECT wallet_balance FROM students WHERE user_id = ?");
    $stmt->execute([$student_id]);
    $balance = $stmt->fetchColumn();
    return $balance >= $fare;
}

/**
 * Get current occupancy of a schedule
 */
function getScheduleOccupancy($pdo, $schedule_id) {
    $stmt = $pdo->prepare("SELECT COUNT(*) FROM bookings WHERE schedule_id = ? AND status = 'active'");
    $stmt->execute([$schedule_id]);
    return $stmt->fetchColumn();
}

/**
 * Standardized Orange/Dark Gray notification
 */
function flashMessage($message, $type = 'success') {
    $_SESSION['flash'] = ['msg' => $message, 'type' => $type];
}
?>