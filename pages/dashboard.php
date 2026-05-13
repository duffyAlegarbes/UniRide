<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkLogin();

$role = $_SESSION['role'];
include '../includes/header.php'; 
?>

<div class="container" style="padding: 20px;">
    <h1>Welcome, <?php echo htmlspecialchars($_SESSION['full_name']); ?></h1>
    <p>You are logged in as: <strong><?php echo ucfirst($role); ?></strong></p>

    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-top: 30px;">
        <?php if ($role == 'student'): ?>
            <div class="card" style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid var(--primary);">
                <h3>Quick Book</h3>
                <p>Reserve your seat for the next campus shuttle.</p>
                <a href="student_booking.php" class="btn-primary" style="display:block; text-align:center; text-decoration:none;">Book Now</a>
            </div>
            <div class="card" style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid var(--dark);">
                <h3>My Wallet</h3>
                <p>Check balance and manage transit credits.</p>
                <a href="student_wallet.php" class="btn-primary" style="display:block; text-align:center; text-decoration:none; background: var(--dark);">View Wallet</a>
            </div>
        <?php else: ?>
            <div class="card" style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid var(--primary);">
                <h3>System Stats</h3>
                <p>View revenue, occupancy, and passenger data.</p>
                <a href="admin_stats.php" class="btn-primary" style="display:block; text-align:center; text-decoration:none;">View Stats</a>
            </div>
            <div class="card" style="background: white; padding: 20px; border-radius: 8px; border-left: 5px solid var(--dark);">
                <h3>Manage Routes</h3>
                <p>Create or update bus schedules and fares.</p>
                <a href="admin_routes.php" class="btn-primary" style="display:block; text-align:center; text-decoration:none; background: var(--dark);">Edit Routes</a>
            </div>
        <?php endif; ?>
    </div>
</div>

<?php include '../includes/footer.php'; ?>  