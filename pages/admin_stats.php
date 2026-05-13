<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkAdmin();

// Most popular route
$popularRoute = $pdo->query("
    SELECT r.origin, r.destination, COUNT(b.id) as total 
    FROM bookings b 
    JOIN schedules s ON b.schedule_id = s.id 
    JOIN routes r ON s.route_id = r.id 
    GROUP BY r.id ORDER BY total DESC LIMIT 1
")->fetch();

// Total Revenue
$totalRev = $pdo->query("SELECT SUM(r.fare) FROM bookings b JOIN schedules s ON b.schedule_id = s.id JOIN routes r ON s.route_id = r.id WHERE b.status = 'active'")->fetchColumn();

include '../includes/header.php';
?>

<div class="container" style="padding: 20px;">
    <h2>System Analytics</h2>
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
        <div style="background: white; padding: 20px; border-radius: 8px;">
            <h4>Revenue Performance</h4>
            <p style="font-size: 2rem;">$<?php echo number_format($totalRev, 2); ?></p>
        </div>
        <div style="background: white; padding: 20px; border-radius: 8px;">
            <h4>Busiest Route</h4>
            <p style="font-size: 1.2rem;"><?php echo $popularRoute['origin'] . " → " . $popularRoute['destination']; ?></p>
            <p><?php echo $popularRoute['total']; ?> total bookings</p>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>