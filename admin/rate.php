<?php
session_start();
require '../includes/db_connect.php';

// Hakikisha ni admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

$sql = "
    SELECT r.id, r.rating, r.comment, r.created_at, 
           c.username AS client_name, 
           f.username AS freelancer_name
    FROM ratings r
    JOIN users c ON r.client_id = c.id
    JOIN users f ON r.freelancer_id = f.id
";

if ($search !== '') {
    $sql .= " WHERE f.username LIKE ? OR c.username LIKE ?";
    $sql .= " ORDER BY r.created_at DESC";
    $stmt = $conn->prepare($sql);
    $likeSearch = "%$search%";
    $stmt->bind_param("ss", $likeSearch, $likeSearch);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    $sql .= " ORDER BY r.created_at DESC";
    $result = $conn->query($sql);
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>All Freelancer Ratings</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 1000px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { color: #1dbf73; text-align: center; margin-bottom: 20px; }
        .search-bar { text-align: center; margin-bottom: 20px; }
        .search-bar input[type="text"] { padding: 10px; width: 300px; border-radius: 6px; border: 1px solid #ccc; }
        .search-bar button { padding: 10px 15px; background-color: #1dbf73; color: white; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 12px; border-bottom: 1px solid #ccc; text-align: left; }
        th { background-color: #1dbf73; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .back { text-align: center; margin-top: 20px; }
        .back a { color: #1dbf73; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h2>⭐ All Freelancer Ratings</h2>
    <div class="search-bar">
        <form method="GET">
            <input type="text" name="search" placeholder="Search by client or freelancer" value="<?= htmlspecialchars($search) ?>">
            <button type="submit">Search</button>
        </form>
    </div>

    <?php if ($result->num_rows > 0): ?>
        <table>
            <tr>
                <th>Client</th>
                <th>Freelancer</th>
                <th>Rating</th>
                <th>Comment</th>
                <th>Date</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?= htmlspecialchars($row['client_name']) ?></td>
                    <td><?= htmlspecialchars($row['freelancer_name']) ?></td>
                    <td><?= str_repeat('⭐', $row['rating']) ?> (<?= $row['rating'] ?>)</td>
                    <td><?= nl2br(htmlspecialchars($row['comment'])) ?></td>
                    <td><?= date('d M Y H:i', strtotime($row['created_at'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:gray;">No ratings found.</p>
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
