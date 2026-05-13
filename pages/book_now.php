<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkStudent();

$student_id = $_SESSION['user_id'];
$error = '';
$success = '';

if (isset($_POST['schedule_id'])) {
    $schedule_id = $_POST['schedule_id'];

    try {
        $pdo->beginTransaction();

        // 1. Get Schedule & Route details (Lock for Update to prevent race conditions)
        $stmt = $pdo->prepare("
            SELECT s.id, r.fare, b.capacity, 
            (SELECT COUNT(*) FROM bookings WHERE schedule_id = s.id AND status = 'active') as current_bookings
            FROM schedules s
            JOIN routes r ON s.route_id = r.id
            JOIN buses b ON s.plate_number = b.plate_number
            WHERE s.id = ? FOR UPDATE
        ");
        $stmt->execute([$schedule_id]);
        $sched = $stmt->fetch();

        // 2. Rule: Capacity Enforcement
        if ($sched['current_bookings'] >= $sched['capacity']) {
            throw new Exception("This bus is full (50/50 seats).");
        }

        // 3. Rule: Duplicate Booking Prevention
        $stmt = $pdo->prepare("SELECT id FROM bookings WHERE student_id = ? AND schedule_id = ? AND status = 'active'");
        $stmt->execute([$student_id, $schedule_id]);
        if ($stmt->fetch()) {
            throw new Exception("You have already booked a seat on this schedule.");
        }

        // 4. Rule: Insufficient Funds
        $stmt = $pdo->prepare("SELECT wallet_balance FROM students WHERE user_id = ? FOR UPDATE");
        $stmt->execute([$student_id]);
        $balance = $stmt->fetchColumn();

        if ($balance < $sched['fare']) {
            throw new Exception("Insufficient wallet balance. Please top up.");
        }

        // 5. Action: Deduct Fare
        $stmt = $pdo->prepare("UPDATE students SET wallet_balance = wallet_balance - ? WHERE user_id = ?");
        $stmt->execute([$sched['fare'], $student_id]);

        // 6. Action: Create Booking
        $qr_payload = "BOOK-" . $student_id . "-" . $schedule_id . "-" . time();
        $stmt = $pdo->prepare("INSERT INTO bookings (student_id, schedule_id, qr_code) VALUES (?, ?, ?)");
        $stmt->execute([$student_id, $schedule_id, $qr_payload]);

        $pdo->commit();
        $success = "Booking successful! Fare deducted.";
    } catch (Exception $e) {
        $pdo->rollBack();
        $error = $e->getMessage();
    }
}

// Fetch available schedules for the UI
$schedules = $pdo->query("
    SELECT s.id, r.origin, r.destination, r.fare, s.departure_time, b.capacity,
    (SELECT COUNT(*) FROM bookings WHERE schedule_id = s.id AND status = 'active') as booked_seats
    FROM schedules s 
    JOIN routes r ON s.route_id = r.id 
    JOIN buses b ON s.plate_number = b.plate_number
    WHERE s.departure_time > NOW()
")->fetchAll();

include '../includes/header.php';
?>

<!-- UI for Available Schedules -->
<div class="auth-container" style="max-width: 800px;">
    <h2>Available Rides</h2>
    <?php if($error): ?><div class="alert alert-error"><?php echo $error; ?></div><?php endif; ?>
    <?php if($success): ?><div class="alert" style="background: #d4edda; color: #155724;"><?php echo $success; ?></div><?php endif; ?>
    
    <?php foreach($schedules as $s): ?>
    <div style="border: 1px solid #ddd; padding: 15px; margin-bottom: 10px; display: flex; justify-content: space-between; align-items: center;">
        <div>
            <strong><?php echo $s['origin']; ?> to <?php echo $s['destination']; ?></strong><br>
            <small><?php echo date('M d, H:i', strtotime($s['departure_time'])); ?></small>
            <p>Seats: <?php echo $s['booked_seats']; ?>/<?php echo $s['capacity']; ?> | Fare: $<?php echo $s['fare']; ?></p>
        </div>
        <form method="POST">
            <input type="hidden" name="schedule_id" value="<?php echo $s['id']; ?>">
            <button type="submit" class="btn-primary" style="width: auto;" 
                <?php echo ($s['booked_seats'] >= $s['capacity']) ? 'disabled' : ''; ?>>
                <?php echo ($s['booked_seats'] >= $s['capacity']) ? 'Full' : 'Book Seat'; ?>
            </button>
        </form>
    </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>