<?php
session_start();
require '../includes/db_connect.php';

// Hakikisha ni admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$message = '';

// Approve withdrawal request
if (isset($_GET['approve']) && is_numeric($_GET['approve'])) {
    $payment_id = intval($_GET['approve']);

    $check = $conn->prepare("SELECT * FROM payments WHERE id = ? AND status = 'pending_withdrawal'");
    $check->bind_param("i", $payment_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows == 1) {
        $conn->query("UPDATE payments SET status = 'withdrawn' WHERE id = $payment_id");
        $message = "\u2705 Withdrawal approved for Payment #$payment_id.";
    } else {
        $message = "\u26A0\uFE0F Invalid or already approved.";
    }
}

// Fetch pending withdrawals
$query = $conn->prepare("SELECT p.id, p.amount, p.created_at, u.username AS freelancer_name
                         FROM payments p
                         JOIN users u ON p.freelancer_id = u.id
                         WHERE p.status = 'pending_withdrawal'
                         ORDER BY p.created_at DESC");
$query->execute();
$result = $query->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Approve Withdrawals</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f2f2f2; margin: 0; padding: 0; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #1dbf73; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ccc; text-align: left; }
        th { background-color: #1dbf73; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn-approve { background-color: #1dbf73; color: white; padding: 6px 10px; border: none; border-radius: 5px; text-decoration: none; font-weight: bold; }
        .btn-approve:hover { background-color: #17a865; }
        .msg { text-align: center; margin: 10px 0; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>🔐 Approve Freelancer Withdrawals</h2>
    <?php if ($message): ?>
        <p class="msg"> <?= htmlspecialchars($message) ?> </p>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Payment ID</th>
                <th>Freelancer</th>
                <th>Amount</th>
                <th>Requested At</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td><?= htmlspecialchars($row['freelancer_name']) ?></td>
                    <td>$<?= number_format($row['amount'], 2) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                    <td><a class="btn-approve" href="approve_withdrawals.php?approve=<?= $row['id'] ?>">Approve</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:gray;">No pending withdrawal requests.</p>
    <?php endif; ?>

    <p style="text-align:center; margin-top:20px;"><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
</script>
<div id="google_translate_element"></div>
<script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en',
      includedLanguages: 'en,sw,fr,ar,es', // ongeza lugha unazotaka
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    }, 'google_translate_element');
  }
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

</body>
</html>
