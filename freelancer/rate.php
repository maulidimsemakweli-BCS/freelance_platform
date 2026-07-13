<?php
session_start();
require '../includes/db_connect.php';

// Hakikisha ni freelancer
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

$freelancer_id = $_SESSION['user_id'];

$sql = "
    SELECT r.rating, r.comment, r.created_at, u.username AS client_name
    FROM ratings r
    JOIN users u ON r.client_id = u.id
    WHERE r.freelancer_id = ?
    ORDER BY r.created_at DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $freelancer_id);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Ratings</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 0; margin: 0; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #1dbf73; text-align: center; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { padding: 12px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #1dbf73; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #1dbf73; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h2>🌟 My Ratings from Clients</h2>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Client</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Date</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['client_name']) ?></td>
                    <td><?= str_repeat('⭐', $row['rating']) ?> (<?= $row['rating'] ?>)</td>
                    <td><?= nl2br(htmlspecialchars($row['comment'])) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:gray;">You have no ratings yet.</p>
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

</div>
</body>
</html>
