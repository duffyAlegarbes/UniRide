<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkAdmin();

// 1. Calculate Total Revenue (Only from active/successful bookings)
$revStmt = $pdo->query("
    SELECT SUM(r.fare) 
    FROM bookings b 
    JOIN schedules s ON b.schedule_id = s.id 
    JOIN routes r ON s.route_id = r.id 
    WHERE b.status = 'active'
");
$total_revenue = $revStmt->fetchColumn() ?? 0;

// 2. Total Passengers
$passStmt = $pdo->query("SELECT COUNT(*) FROM bookings WHERE status = 'active'");
$total_passengers = $passStmt->fetchColumn();

// 3. Occupancy Rate (Booked seats / Total Capacity across all schedules)
$occStmt = $pdo->query("
    SELECT 
        (SELECT COUNT(*) FROM bookings WHERE status = 'active') / 
        (SELECT SUM(b.capacity) FROM schedules s JOIN buses b ON s.plate_number = b.plate_number) * 100
");
$occupancy_rate = $occStmt->fetchColumn() ?? 0;
include '../includes/header.php'; 
?>

<div class="container" style="padding: 20px;">
    <h2 style="color: var(--dark);">Admin Analytics</h2>
    
    <div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 20px; margin-bottom: 30px;">
        <div style="background: var(--primary); color: white; padding: 20px; border-radius: 8px;">
            <h3>Total Revenue</h3>
            <h1>$<?php echo number_format($total_revenue, 2); ?></h1>
        </div>
        <div style="background: var(--dark); color: white; padding: 20px; border-radius: 8px;">
            <h3>Passengers</h3>
            <h1><?php echo $total_passengers; ?></h1>
        </div>
        <div style="background: #636e72; color: white; padding: 20px; border-radius: 8px;">
            <h3>Avg. Occupancy</h3>
            <h1><?php echo round($occupancy_rate, 1); ?>%</h1>
        </div>
    </div>

    <div style="display: flex; gap: 20px;">
        <a href="admin_routes.php" class="btn-primary" style="text-decoration:none; text-align:center;">Manage Routes</a>
        <a href="admin_wallet_topup.php" class="btn-primary" style="text-decoration:none; text-align:center; background:#2d3436;">Top-up Student Wallet</a>
    </div>
</div>

<?php include '../includes/footer.php'; ?>