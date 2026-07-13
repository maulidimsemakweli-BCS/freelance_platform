<?php
session_start();
require '../includes/db_connect.php';

// Hakikisha ni admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

// Fetch all payments
$sql = "SELECT p.*, 
               c.username AS client_username, 
               f.username AS freelancer_username
        FROM payments p
        JOIN users c ON p.client_id = c.id
        JOIN users f ON p.freelancer_id = f.id
        ORDER BY p.created_at DESC";

$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>All Payments</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 1100px; margin: 30px auto; background: #fff; padding: 25px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #1dbf73; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; font-size: 14px; }
        th, td { padding: 12px; border-bottom: 1px solid #ccc; text-align: left; }
        th { background-color: #1dbf73; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
    </style>
</head>
<body>
<div class="container">
    <h2>💳 All Payment Records</h2>

    <table>
        <tr>
            <th>Order ID</th>
            <th>Client</th>
            <th>Phone</th>
            <th>Account</th>
            <th>Freelancer</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Date</th>
        </tr>
        <?php if ($result->num_rows > 0): ?>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td>#<?= $row['order_id'] ?></td>
                    <td><?= htmlspecialchars($row['client_name'] ?: $row['client_username']) ?></td>
                    <td><?= htmlspecialchars($row['phone_number'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['payment_account'] ?? '-') ?></td>
                    <td><?= htmlspecialchars($row['freelancer_username']) ?></td>
                    <td>$<?= number_format($row['amount'], 2) ?></td>
                    <td><?= ucfirst($row['status']) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
        <?php else: ?>
            <tr><td colspan="8" style="text-align:center; color:gray;">No payment records found.</td></tr>
        <?php endif; ?>
    </table>
</div>
<a href="dashboard.php">← Back to Dashboard</a>
</body>
</html>
