<?php
session_start();
require '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

$client_id = $_SESSION['user_id'];
$message = '';
$showForm = false;
$order_id = 0;
$order = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['pay_order_id'])) {
    // Malipo baada ya kujaza form
    $order_id = intval($_POST['pay_order_id']);
    $client_name = trim($_POST['client_name']);
    $phone = trim($_POST['phone_number']);
    $account = trim($_POST['payment_account']);

    if ($client_name && $phone && $account) {
        $stmt = $conn->prepare("SELECT o.*, g.price, g.freelancer_id FROM orders o JOIN gigs g ON o.gig_id = g.id WHERE o.id = ? AND o.client_id = ? AND o.status = 'approved'");
        $stmt->bind_param("ii", $order_id, $client_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $order = $result->fetch_assoc();
            $amount = $order['price'];
            $freelancer_id = $order['freelancer_id'];

            // Insert payment
            $insert = $conn->prepare("INSERT INTO payments (order_id, client_id, freelancer_id, amount, status, client_name, phone_number, payment_account) VALUES (?, ?, ?, ?, 'paid', ?, ?, ?)");
            $insert->bind_param("iiidsss", $order_id, $client_id, $freelancer_id, $amount, $client_name, $phone, $account);

            if ($insert->execute()) {
                $conn->query("UPDATE orders SET status = 'paid' WHERE id = $order_id");
                $message = "✅ Payment successful!";
            } else {
                $message = "❌ Payment failed: " . $insert->error;
            }
        } else {
            $message = "⚠️ Order not found or already paid.";
        }
    } else {
        $message = "⚠️ Please fill all fields.";
        $showForm = true;
        $order_id = intval($_POST['pay_order_id']);
    }
} elseif (isset($_GET['pay'])) {
    // Onyesha form ya malipo
    $order_id = intval($_GET['pay']);
    $stmt = $conn->prepare("SELECT o.id, g.title, g.price FROM orders o JOIN gigs g ON o.gig_id = g.id WHERE o.id = ? AND o.client_id = ? AND o.status = 'approved'");
    $stmt->bind_param("ii", $order_id, $client_id);
    $stmt->execute();
    $order = $stmt->get_result()->fetch_assoc();

    if ($order) {
        $showForm = true;
    } else {
        $message = "⚠️ Order not found or already paid.";
    }
}

// Fetch orders approved but not paid yet
$pendingQuery = $conn->prepare("SELECT o.id, g.title, g.price, o.created_at FROM orders o JOIN gigs g ON o.gig_id = g.id WHERE o.client_id = ? AND o.status = 'approved'");
$pendingQuery->bind_param("i", $client_id);
$pendingQuery->execute();
$pendingOrders = $pendingQuery->get_result();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Make Payment</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; padding: 40px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 8px rgba(0,0,0,0.1); }
        h2 { color: #1dbf73; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ccc; }
        th { background-color: #1dbf73; color: white; }
        .btn { background: #1dbf73; color: white; border: none; padding: 10px 16px; border-radius: 6px; font-weight: bold; cursor: pointer; }
        .msg { text-align: center; margin-bottom: 15px; font-weight: bold; }
        form input { width: 100%; padding: 10px; margin-bottom: 12px; border-radius: 6px; border: 1px solid #ccc; }
    </style>
</head>
<body>
<div class="container">
    <h2>💳 Payment Section</h2>

    <?php if ($message): ?>
        <div class="msg"><?= htmlspecialchars($message) ?></div>
    <?php endif; ?>

    <?php if ($showForm && $order): ?>
        <form method="POST">
            <p><strong>Order #<?= $order_id ?></strong> - <?= htmlspecialchars($order['title']) ?> — <strong>$<?= number_format($order['price'], 2) ?></strong></p>
            <input type="hidden" name="pay_order_id" value="<?= $order_id ?>">
            <input type="text" name="client_name" placeholder="Your Name" required>
            <input type="text" name="phone_number" placeholder="Phone Number" required>
            <input type="text" name="payment_account" placeholder="Payment Account" required>
            <button class="btn" type="submit">Confirm Payment</button>
        </form>
        <br><a href="payment.php">← Back</a>
    <?php elseif (!$showForm): ?>
        <?php if ($pendingOrders->num_rows > 0): ?>
            <table>
                <tr>
                    <th>Order</th>
                    <th>Gig</th>
                    <th>Amount</th>
                    <th>Date</th>
                    <th>Pay</th>
                </tr>
                <?php while ($row = $pendingOrders->fetch_assoc()): ?>
                    <tr>
                        <td>#<?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['title']) ?></td>
                        <td>$<?= number_format($row['price'], 2) ?></td>
                        <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                        <td><a class="btn" href="payment.php?pay=<?= $row['id'] ?>">Pay Now</a></td>
                    </tr>
                <?php endwhile; ?>
            </table>
        <?php else: ?>
            <p style="text-align:center; color:gray;">No approved orders to pay.</p>
        <?php endif; ?>
    <?php endif; ?>
     <a href="dashboard.php">← Back to Dashboard</a>
</div>
</body>
</html>
