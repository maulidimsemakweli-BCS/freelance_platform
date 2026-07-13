<?php
session_start();
require '../includes/db_connect.php';

// Hakikisha ni client
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

$client_id = $_SESSION['user_id'];

// Pata historia ya malipo ya client huyu
$query = $conn->prepare("SELECT p.id AS payment_id, p.amount, p.created_at, g.title AS gig_title, u.username AS freelancer
                         FROM payments p
                         JOIN orders o ON p.order_id = o.id
                         JOIN gigs g ON o.gig_id = g.id
                         JOIN users u ON p.freelancer_id = u.id
                         WHERE p.client_id = ?
                         ORDER BY p.created_at DESC");
$query->bind_param("i", $client_id);
$query->execute();
$result = $query->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>Payment History</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f2f2f2; margin: 0; padding: 0; }
        .container { max-width: 900px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #1dbf73; text-align: center; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #1dbf73; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #1dbf73; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h2>📜 Payment History</h2>
    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Payment ID</th>
                <th>Gig</th>
                <th>Freelancer</th>
                <th>Amount</th>
                <th>Date</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= $row['payment_id'] ?></td>
                    <td><?= htmlspecialchars($row['gig_title']) ?></td>
                    <td><?= htmlspecialchars($row['freelancer']) ?></td>
                    <td>$<?= number_format($row['amount'], 2) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:gray;">You have no payments yet.</p>
    <?php endif; ?>

    <div class="back">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>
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
