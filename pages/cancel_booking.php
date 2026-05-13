<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkStudent();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $booking_id = $_POST['booking_id'];
    $student_id = $_SESSION['user_id'];

    try {
        $pdo->beginTransaction();

        // 1. Get Booking and Schedule time
        $stmt = $pdo->prepare("
            SELECT b.id, r.fare, s.departure_time 
            FROM bookings b
            JOIN schedules s ON b.schedule_id = s.id
            JOIN routes r ON s.route_id = r.id
            WHERE b.id = ? AND b.student_id = ? AND b.status = 'active'
        ");
        $stmt->execute([$booking_id, $student_id]);
        $booking = $stmt->fetch();

        if ($booking) {
            $departure = strtotime($booking['departure_time']);
            $now = time();
            $diff_mins = ($departure - $now) / 60;

            // 2. Check 30-minute Rule
            if ($diff_mins >= 30) {
                // Refund Money
                $stmt = $pdo->prepare("UPDATE students SET wallet_balance = wallet_balance + ? WHERE user_id = ?");
                $stmt->execute([$booking['fare'], $student_id]);
                
                // Update Booking Status
                $stmt = $pdo->prepare("UPDATE bookings SET status = 'refunded' WHERE id = ?");
                $stmt->execute([$booking_id]);
                
                $pdo->commit();
                header("Location: student_dashboard.php?success=refunded");
            } else {
                throw new Exception("Cancellations only allowed up to 30 mins before departure.");
            }
        }
    } catch (Exception $e) {
        $pdo->rollBack();
        echo "Error: " . $e->getMessage();
    }
}

include '../includes/header.php';
?>

<?php include '../includes/footer.php'; ?>