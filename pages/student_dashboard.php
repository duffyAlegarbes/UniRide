<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkStudent();

$student_id = $_SESSION['user_id'];

// Get Wallet Balance
$stmt = $pdo->prepare("SELECT wallet_balance FROM students WHERE user_id = ?");
$stmt->execute([$student_id]);
$balance = $stmt->fetchColumn();

// Get Active Bookings
$stmt = $pdo->prepare("
    SELECT b.id as booking_id, r.origin, r.destination, s.departure_time, r.fare, b.status 
    FROM bookings b
    JOIN schedules s ON b.schedule_id = s.id
    JOIN routes r ON s.route_id = r.id
    WHERE b.student_id = ? AND b.status = 'active'
    ORDER BY s.departure_time ASC
");
$stmt->execute([$student_id]);
$my_bookings = $stmt->fetchAll();

include '../includes/header.php';
?>

<!-- UI Component -->
<div class="container">
    <div style="background: var(--dark); color: white; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <h3>Welcome, <?php echo $_SESSION['full_name']; ?></h3>
        <h1 style="color: var(--primary);">Wallet: $<?php echo number_format($balance, 2); ?></h1>
        <a href="book_now.php" class="btn-primary" style="text-decoration: none; display: inline-block; width: auto;">Book a New Ride</a>
    </div>

    <h4>Your Upcoming Rides</h4>
    <table width="100%" style="border-collapse: collapse; background: white;">
        <tr style="background: #eee;">
            <th style="padding: 10px;">Route</th>
            <th>Departure</th>
            <th>Fare</th>
            <th>Action</th>
        </tr>
        <?php foreach($my_bookings as $booking): ?>
        <tr style="border-bottom: 1px solid #ddd; text-align: center;">
            <td style="padding: 10px;"><?php echo $booking['origin'] . " -> " . $booking['destination']; ?></td>
            <td><?php echo date('M d, H:i', strtotime($booking['departure_time'])); ?></td>
            <td>$<?php echo $booking['fare']; ?></td>
            <td>
                <form action="cancel_booking.php" method="POST">
                    <input type="hidden" name="booking_id" value="<?php echo $booking['booking_id']; ?>">
                    <button type="submit" style="color: red; border: none; background: none; cursor: pointer;">Cancel (Refundable)</button>
                </form>
            </td>
        </tr>
        <?php endforeach; ?>
    </table>
</div>

<?php include '../includes/footer.php'; ?>