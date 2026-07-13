<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

$freelancer_id = $_SESSION['user_id'];
$order_id = $_GET['id'] ?? 0;

// Fetch gig info to verify freelancer owns it
$sql = "
  SELECT o.*, g.title, g.freelancer_id 
  FROM orders o
  JOIN gigs g ON o.gig_id = g.id
  WHERE o.id = ? AND g.freelancer_id = ?
";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $order_id, $freelancer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("⚠️ Order not found or not assigned to you.");
}

$order = $result->fetch_assoc();

// Form submission
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $message = trim($_POST['message']);
    $new_status = $_POST['status'];

    // Save response
    $insert = $conn->prepare("INSERT INTO order_responses (order_id, freelancer_id, message, status) VALUES (?, ?, ?, ?)");
    $insert->bind_param("iiss", $order_id, $freelancer_id, $message, $new_status);

    if ($insert->execute()) {
        // Update order status too
        $update = $conn->prepare("UPDATE orders SET status = ? WHERE id = ?");
        $update->bind_param("si", $new_status, $order_id);
        $update->execute();

        $success = "✅ Response sent successfully!";
    } else {
        $error = "❌ Error: " . $insert->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Respond to Order</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body { font-family: 'Segoe UI', sans-serif; background: #f4f4f4; padding: 40px; }
    .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 12px; box-shadow: 0 10px 20px rgba(0,0,0,0.1); }
    h2 { text-align: center; color: #1dbf73; margin-bottom: 20px; }
    label { display: block; margin-top: 15px; font-weight: bold; }
    textarea, select { width: 100%; padding: 12px; margin-top: 5px; font-size: 15px; border-radius: 8px; border: 1px solid #ccc; }
    button { margin-top: 20px; width: 100%; background: #1dbf73; color: white; padding: 12px; border: none; border-radius: 8px; font-weight: bold; cursor: pointer; }
    .message { margin-top: 15px; text-align: center; font-weight: bold; }
    .success { color: green; }
    .error { color: red; }
    .back { margin-top: 20px; text-align: center; }
    .back a { color: #1dbf73; text-decoration: none; }
  </style>
</head>
<body>

<div class="container">
  <h2>📝 Respond to Order #<?= $order['id'] ?></h2>
  <p><strong>Gig:</strong> <?= htmlspecialchars($order['title']) ?></p>
  <p><strong>Status:</strong> <?= htmlspecialchars($order['status']) ?></p>

  <?php if ($success): ?>
    <div class="message success"><?= $success ?></div>
  <?php elseif ($error): ?>
    <div class="message error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">
    <label>Your Message:</label>
    <textarea name="message" rows="5" required></textarea>

    <label>Update Order Status:</label>
    <select name="status" required>
      <option value="in_progress">In Progress</option>
      <option value="completed">Completed</option>
    </select>

    <button type="submit">Send Response</button>
  </form>

  <div class="back">
    <a href="my_orders.php">← Back to My Orders</a>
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
