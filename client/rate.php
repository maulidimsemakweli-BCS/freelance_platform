<?php
session_start();
require '../includes/db_connect.php';

// Hakikisha ni client
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

$client_id = $_SESSION['user_id'];
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "
    SELECT r.rating, r.comment, r.created_at, u.username AS freelancer_name
    FROM ratings r
    JOIN users u ON r.freelancer_id = u.id
    WHERE r.client_id = ?
";

if ($search !== '') {
    $sql .= " AND u.username LIKE ?";
    $sql .= " ORDER BY r.created_at DESC";
    $stmt = $conn->prepare($sql);
    $likeSearch = "%$search%";
    $stmt->bind_param("is", $client_id, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql .= " ORDER BY r.created_at DESC";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $client_id);
    $stmt->execute();
    $result = $stmt->get_result();
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>My Given Ratings</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; padding: 0; margin: 0; }
        .container { max-width: 800px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #1dbf73; text-align: center; }
        .search-bar { text-align: center; margin-bottom: 20px; }
        .search-bar input[type="text"] { padding: 10px; width: 300px; border-radius: 6px; border: 1px solid #ccc; }
        .search-bar button { padding: 10px 15px; background-color: #1dbf73; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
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
    <h2>📝 My Ratings Given to Freelancers</h2>

    <div class="search-bar">
        <form method="GET">
            <input type="text" name="search" placeholder="Search by freelancer name" value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Freelancer</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Date</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['freelancer_name']) ?></td>
                    <td><?= str_repeat('⭐', $row['rating']) ?> (<?= $row['rating'] ?>)</td>
                    <td><?= nl2br(htmlspecialchars($row['comment'])) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:gray;">You haven't rated any freelancers yet.</p>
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
