<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';
checkAdmin();

// Handle New Route Submission
if (isset($_POST['add_route'])) {
    $stmt = $pdo->prepare("INSERT INTO routes (origin, destination, fare) VALUES (?, ?, ?)");
    $stmt->execute([$_POST['origin'], $_POST['destination'], $_POST['fare']]);
}

$routes = $pdo->query("SELECT * FROM routes ORDER BY id DESC")->fetchAll();
include '../includes/header.php'; 
?>

<div class="container" style="max-width: 900px; margin: auto; padding: 20px;">
    <h2>Route Management</h2>
    
    <!-- Add Route Form -->
    <form method="POST" style="display: flex; gap: 10px; background: #fff; padding: 20px; border-radius: 8px; margin-bottom: 20px;">
        <input type="text" name="origin" placeholder="Origin" required>
        <input type="text" name="destination" placeholder="Destination" required>
        <input type="number" step="0.01" name="fare" placeholder="Fare $" required>
        <button type="submit" name="add_route" class="btn-primary">Add Route</button>
    </form>

    <!-- Route List -->
    <table width="100%" style="background: white; border-collapse: collapse;">
        <thead>
            <tr style="background: var(--dark); color: white; text-align: left;">
                <th style="padding: 10px;">ID</th>
                <th>Origin</th>
                <th>Destination</th>
                <th>Fare</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach($routes as $r): ?>
            <tr style="border-bottom: 1px solid #ddd;">
                <td style="padding: 10px;"><?php echo $r['id']; ?></td>
                <td><?php echo $r['origin']; ?></td>
                <td><?php echo $r['destination']; ?></td>
                <td>$<?php echo $r['fare']; ?></td>
            </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
</div>

<?php include '../includes/footer.php'; ?>