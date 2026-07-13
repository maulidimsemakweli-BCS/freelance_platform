<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

$client_id = $_SESSION['user_id'];

$stmt = $conn->prepare("
    SELECT 
        orders.id AS order_id,
        gigs.title AS gig_title,
        users.username AS freelancer,
        orders.status,
        orders.created_at
    FROM orders
    INNER JOIN gigs ON orders.gig_id = gigs.id
    INNER JOIN users ON gigs.freelancer_id = users.id
    WHERE orders.client_id = ?
    ORDER BY orders.created_at DESC
");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My placed Gigs - Client</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      background: #f4f4f4;
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
    }

    h2 {
      text-align: center;
      color: #1dbf73;
      margin-bottom: 30px;
    }

    table {
      width: 100%;
      border-collapse: collapse;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    th, td {
      padding: 14px 20px;
      border-bottom: 1px solid #eee;
      text-align: left;
    }

    th {
      background: #1dbf73;
      color: white;
    }

    tr:hover {
      background: #f1f1f1;
    }

    .status {
      text-transform: capitalize;
      font-weight: bold;
    }

    .pending { color: #e67e22; }
    .in_progress { color: #3498db; }
    .completed { color: #2ecc71; }

    .back {
      margin-top: 20px;
      text-align: center;
    }

    .back a {
      text-decoration: none;
      color: #1dbf73;
      font-weight: bold;
    }
  </style>
</head>
<body>

<h2>📦 My placed Gigs</h2>

<?php if ($result->num_rows > 0): ?>
  <table>
    <tr>
      <th>Gigs ID</th>
      <th>Gig</th>
      <th>Freelancer</th>
      <th>Status</th>
      <th>Date</th>
    </tr>
    <?php while ($row = $result->fetch_assoc()): ?>
      <tr>
        <td>#<?= $row['order_id'] ?></td>
        <td><?= htmlspecialchars($row['gig_title']) ?></td>
        <td><?= htmlspecialchars($row['freelancer']) ?></td>
        <?php
$status = $row['status'] ?: 'Approved'; // fallback to 'pending' if empty/null
$colorClass = $status === 'approved' ? 'completed' : ($status === 'pending' ? 'pending' : ($status === 'cancelled' ? 'in_progress' : ''));
?>
<td class="status <?= $colorClass ?>"><?= ucfirst($status) ?></td>

        <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
      </tr>
    <?php endwhile; ?>
  </table>
<?php else: ?>
  <p style="text-align:center; font-weight:bold;">⚠️ You have no orders yet.</p>
<?php endif; ?>

<div class="back">
  <a href="dashboard.php">← Back to Dashboard</a>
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
