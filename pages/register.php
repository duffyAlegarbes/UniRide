<?php
require_once '../includes/db.php';
require_once '../includes/functions.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = $_POST['role']; // 'student' or 'admin'
    $dept_or_balance = ($role == 'admin') ? $_POST['department'] : 0.00;

    try {
        $pdo->beginTransaction();

        // 1. Insert into SUPERTYPE (users)
        $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role) VALUES (?, ?, ?, ?)");
        $stmt->execute([$full_name, $email, $password, $role]);
        $userId = $pdo->lastInsertId();

        // 2. Insert into SUBTYPE
        if ($role == 'student') {
            $stmt = $pdo->prepare("INSERT INTO students (user_id, wallet_balance) VALUES (?, ?)");
            $stmt->execute([$userId, 0.00]); // Business Rule: 0.00 balance onboarding
        } else {
            $stmt = $pdo->prepare("INSERT INTO admins (user_id, department) VALUES (?, ?)");
            $stmt->execute([$userId, $dept_or_balance]);
        }

        $pdo->commit();
        header("Location: login.php?registered=success");
        exit();

    } catch (Exception $e) {
        $pdo->rollBack();
        $error = "Registration failed. Email might already exist.";
    }
}

include '../includes/header.php';
?>

<!-- HTML Form -->
<div class="auth-container">
    <h2>UniRide Registration</h2>
    <?php if($error): ?> <div class="alert alert-error"><?php echo $error; ?></div> <?php endif; ?>
    <form method="POST">
        <div class="form-group"><input type="text" name="full_name" placeholder="Full Name" required></div>
        <div class="form-group"><input type="email" name="email" placeholder="Email Address" required></div>
        <div class="form-group"><input type="password" name="password" placeholder="Password" required></div>
        <div class="form-group">
            <select name="role" id="role-select" onchange="toggleDeptField()">
                <option value="student">Student</option>
                <option value="admin">Administrator</option>
            </select>
        </div>
        <div id="dept-field" class="form-group" style="display:none;">
            <input type="text" name="department" placeholder="Department (e.g. Finance)">
        </div>
        <button type="submit" class="btn-primary">Create Account</button>
    </form>
    <p>Already have an account? <a href="login.php">Login here</a></p>
</div>

<script>
function toggleDeptField() {
    const role = document.getElementById('role-select').value;
    document.getElementById('dept-field').style.display = (role === 'admin') ? 'block' : 'none';
}
</script>

<?php include '../includes/footer.php'; ?>