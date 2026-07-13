<?php
session_start();
require '../includes/db_connect.php';

// Hakikisha ni freelancer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

$freelancer_id = $_SESSION['user_id'];

// Fetch freelancer-specific payments
$sql = "SELECT p.*, 
               c.username AS client_username 
        FROM payments p
        JOIN users c ON p.client_id = c.id
        WHERE p.freelancer_id = ?
        ORDER BY p.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $freelancer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Payments</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 1000px; margin: 30px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #1dbf73; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th, td { padding: 12px; border-bottom: 1px solid #ccc; text-align: left; }
        th { background-color: #1dbf73; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
<div class="container">
    <h2>💰 My Received Payments</h2>

    <table>
        <tr>
            <th>Gigs ID</th>
            <th>Client</th>
            <th>Phone</th>
            <th>Payment Account</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $row['order_id'] ?></td>
                    <td><?= htmlspecialchars($row['client_name'] ?? $row['client_username']) ?></td>
                    <td><?= htmlspecialchars($row['phone_number'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['payment_account'] ?? '-') ?></td>
                    <td>$<?= number_format($row['amount'], 2) ?></td>
                    <td><?= ucfirst($row['status']) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="7" style="text-align:center; color:gray;">No payment records yet.</td></tr>
        <?php endif; ?>
    </table>
</div>
<a href="dashboard.php">Dashboard</a>
</body>
</html>
