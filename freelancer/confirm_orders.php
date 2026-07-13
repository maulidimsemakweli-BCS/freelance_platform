<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';
$freelancer_id = $_SESSION['user_id'];
$success = $error = '';

// Process confirmation
if (isset($_GET['confirm']) && is_numeric($_GET['confirm'])) {
    $order_id = intval($_GET['confirm']);
    $stmt = $conn->prepare("UPDATE orders SET status = 'completed' WHERE id = ? AND gig_id IN (SELECT id FROM gigs WHERE freelancer_id = ?)");
    $stmt->bind_param("ii", $order_id, $freelancer_id);
    if ($stmt->execute() && $stmt->affected_rows > 0) {
        $success = "\u2705 Order marked as completed!";
    } else {
        $error = "\u274C Unable to update order. Either not found or not yours.";
    }
}

// Fetch orders to confirm
$query = $conn->prepare("SELECT o.*, g.title FROM orders o JOIN gigs g ON o.gig_id = g.id WHERE g.freelancer_id = ? AND o.status = 'in_progress'");
$query->bind_param("i", $freelancer_id);
$query->execute();
$orders = $query->get_result();
?>

<!DOCTYPE html>
<html>
<head>
  <title>Confirm Orders</title>
  <style>
    body { font-family: sans-serif; background: #f4f4f4; padding: 20px; }
    .container { max-width: 800px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #1dbf73; }
    table { width: 100%; border-collapse: collapse; margin-top: 20px; }
    th, td { padding: 12px; border-bottom: 1px solid #ccc; text-align: left; }
    button { background: #1dbf73; color: white; padding: 8px 16px; border: none; border-radius: 6px; cursor: pointer; }
    .success { color: green; text-align: center; font-weight: bold; }
    .error { color: red; text-align: center; font-weight: bold; }
  </style>
</head>
<body>
  <div class="container">
    <h2>✅ Confirm Completed Orders</h2>

    <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
    <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

    <table>
      <tr>
        <th>Order ID</th>
        <th>Gig Title</th>
        <th>Status</th>
        <th>Action</th>
      </tr>
      <?php while ($row = $orders->fetch_assoc()): ?>
        <tr>
          <td><?= $row['id'] ?></td>
          <td><?= htmlspecialchars($row['title']) ?></td>
          <td><?= $row['status'] ?></td>
          <td><a href="confirm_orders.php?confirm=<?= $row['id'] ?>"><button>Mark as Completed</button></a></td>
        </tr>
      <?php endwhile; ?>
    </table>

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
