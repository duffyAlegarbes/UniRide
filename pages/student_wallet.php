<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkStudent();

$stmt = $pdo->prepare("SELECT wallet_balance FROM students WHERE user_id = ?");
$stmt->execute([$_SESSION['user_id']]);
$balance = $stmt->fetchColumn();

include '../includes/header.php';
?>

<div class="container" style="max-width: 600px; margin-top: 30px;">
    <div style="background: white; padding: 40px; border-radius: 12px; text-align: center; box-shadow: 0 4px 15px rgba(0,0,0,0.05);">
        <p style="color: #666; text-transform: uppercase; letter-spacing: 1px;">Current Balance</p>
        <h1 style="font-size: 3.5rem; color: var(--primary); margin: 10px 0;">$<?php echo number_format($balance, 2); ?></h1>
        <hr style="border: 0; border-top: 1px solid #eee; margin: 20px 0;">
        <p style="font-size: 0.9rem; color: #888;">To top up your wallet, please visit the University Cashier's office with your Student ID.</p>
    </div>
</div>

<?php include '../includes/footer.php'; ?>