<?php
session_start();
require '../includes/db_connect.php';

// Hakikisha ni freelancer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

$freelancer_id = $_SESSION['user_id'];
$message = '';

// Omba kutoa malipo
if (isset($_GET['withdraw']) && is_numeric($_GET['withdraw'])) {
    $payment_id = intval($_GET['withdraw']);

    // Hakikisha malipo ni ya freelancer huyu na hayajawahi kutolewa
    $check = $conn->prepare("SELECT * FROM payments WHERE id = ? AND freelancer_id = ? AND status = 'paid'");
    $check->bind_param("ii", $payment_id, $freelancer_id);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows == 1) {
        $conn->query("UPDATE payments SET status = 'pending_withdrawal' WHERE id = $payment_id");
        $message = "\u2705 Withdrawal request sent. Wait for admin approval.";
    } else {
        $message = "\u274C Invalid or already withdrawn.";
    }
}

// Pata malipo yote ya freelancer huyu
$query = $conn->prepare("SELECT * FROM payments WHERE freelancer_id = ? ORDER BY created_at DESC");
$query->bind_param("i", $freelancer_id);
$query->execute();
$result = $query->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Payments</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f8f8f8; margin: 0; padding: 0; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #1dbf73; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ccc; text-align: left; }
        th { background-color: #1dbf73; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn-withdraw { background-color: #1dbf73; color: white; padding: 6px 10px; border: none; border-radius: 5px; text-decoration: none; font-weight: bold; }
        .btn-withdraw:hover { background-color: #17a865; }
        .msg { text-align: center; margin: 10px 0; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>💰 My Payments</h2>
    <?php if ($message): ?>
        <p class="msg"> <?= htmlspecialchars($message) ?> </p>
    <?php endif; ?>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Payment ID</th>
                <th>Amount Paid</th>
                <th>Withdrawable</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()):
                $withdrawable = max(0, $row['amount'] - 1.00);
            ?>
                <tr>
                    <td><?= $row['id'] ?></td>
                    <td>$<?= number_format($row['amount'], 2) ?></td>
                    <td>$<?= number_format($withdrawable, 2) ?></td>
                    <td><?= ucfirst(str_replace('_', ' ', $row['status'])) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                    <td>
  <?php if ($row['status'] === 'paid'): ?>
      <a class="btn-withdraw" href="freelancer_payments.php?withdraw=<?= $row['id'] ?>">Request Withdrawal</a>
  <?php elseif ($row['status'] === 'pending_withdrawal'): ?>
      <span style="color: green; font-weight: bold;">✅ Successful</span>
  <?php else: ?>
      ✅ Paid
  <?php endif; ?>
</td>

                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:gray;">You have no payments yet.</p>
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
