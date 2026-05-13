<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkAdmin();

$msg = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = $_POST['student_email'];
    $amount = $_POST['amount'];

    // Find student via User Supertype
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ? AND role = 'student'");
    $stmt->execute([$email]);
    $student = $stmt->fetch();

    if ($student) {
        $stmt = $pdo->prepare("UPDATE students SET wallet_balance = wallet_balance + ? WHERE user_id = ?");
        $stmt->execute([$amount, $student['id']]);
        $msg = "Successfully added $$amount to " . htmlspecialchars($email);
    } else {
        $msg = "Error: Student email not found.";
    }
}

include '../includes/header.php'; 
?>

<div class="auth-container">
    <h2>Wallet Top-Up</h2>
    <?php if($msg): ?> <div class="alert" style="background:#eee;"><?php echo $msg; ?></div> <?php endif; ?>
    <form method="POST">
        <div class="form-group">
            <label>Student Email</label>
            <input type="email" name="student_email" required placeholder="student@uni.edu">
        </div>
        <div class="form-group">
            <label>Amount ($)</label>
            <input type="number" step="0.01" name="amount" required>
        </div>
        <button type="submit" class="btn-primary">Load Credits</button>
    </form>
</div>

<?php include '../includes/footer.php'; ?>