<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkStudent();

$schedules = $pdo->query("
    SELECT s.id, r.origin, r.destination, r.fare, s.departure_time, b.capacity,
    (SELECT COUNT(*) FROM bookings WHERE schedule_id = s.id AND status = 'active') as booked_seats
    FROM schedules s 
    JOIN routes r ON s.route_id = r.id 
    JOIN buses b ON s.plate_number = b.plate_number
    WHERE s.departure_time > NOW() AND s.status = 'scheduled'
")->fetchAll();

include '../includes/header.php';
?>

<div class="container" style="padding: 20px;">
    <h2>Book Your Ride</h2>
    <div style="background: white; border-radius: 8px; overflow: hidden;">
        <table width="100%" cellpadding="15" style="border-collapse: collapse;">
            <tr style="background: var(--dark); color: white;">
                <th>Route</th>
                <th>Departure</th>
                <th>Fare</th>
                <th>Availability</th>
                <th>Action</th>
            </tr>
            <?php foreach($schedules as $s): ?>
            <tr style="border-bottom: 1px solid #eee;">
                <td><strong><?php echo $s['origin']; ?> to <?php echo $s['destination']; ?></strong></td>
                <td><?php echo date('M d, g:i A', strtotime($s['departure_time'])); ?></td>
                <td>$<?php echo number_format($s['fare'], 2); ?></td>
                <td><?php echo $s['booked_seats'] . "/" . $s['capacity']; ?> seats</td>
                <td>
                    <form action="process_booking.php" method="POST">
                        <input type="hidden" name="schedule_id" value="<?php echo $s['id']; ?>">
                        <button type="submit" class="btn-primary" style="width: auto;" <?php echo ($s['booked_seats'] >= $s['capacity']) ? 'disabled' : ''; ?>>
                            <?php echo ($s['booked_seats'] >= $s['capacity']) ? 'Full' : 'Book'; ?>
                        </button>
                    </form>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

<?php include '../includes/footer.php'; ?>