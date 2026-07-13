<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

// Search logic
$search = '';
$filter_sql = '';

if (isset($_GET['search']) && !empty(trim($_GET['search']))) {
    $search = $conn->real_escape_string(trim($_GET['search']));
    $filter_sql = " WHERE r.title LIKE '%$search%' 
                    OR r.description LIKE '%$search%' 
                    OR r.category LIKE '%$search%' 
                    OR u.username LIKE '%$search%' ";
}

// Fetch all requests from clients (with or without filter)
$sql = "
    SELECT r.*, u.username AS client_name 
    FROM requests r
    JOIN users u ON r.client_id = u.id
    $filter_sql
    ORDER BY r.created_at DESC
";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Client Job Requests</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      background: #f9f9f9;
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
    }

    h2 {
      text-align: center;
      color: #1dbf73;
      margin-bottom: 30px;
    }

    form.search-form {
      text-align: center;
      margin-bottom: 25px;
    }

    .search-form input[type="text"] {
      padding: 8px;
      width: 300px;
      border-radius: 6px;
      border: 1px solid #ccc;
    }

    .search-form button {
      padding: 8px 16px;
      border: none;
      background: #1dbf73;
      color: white;
      border-radius: 6px;
      cursor: pointer;
      margin-left: 5px;
    }

    .search-form button:hover {
      background: #159e5b;
    }

    .requests-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 25px;
    }

    .request-card {
      background: white;
      border-radius: 12px;
      padding: 20px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
      display: flex;
      flex-direction: column;
      justify-content: space-between;
    }

    .request-card h3 {
      margin-bottom: 10px;
      color: #333;
    }

    .request-card p {
      font-size: 14px;
      color: #555;
    }

    .meta {
      font-size: 13px;
      color: #777;
      margin-top: 10px;
    }

    .budget {
      margin-top: 8px;
      color: #1dbf73;
      font-weight: bold;
    }

    .attachment {
      margin-top: 10px;
    }

    .attachment a {
      text-decoration: none;
      color: #3498db;
    }

    .apply-btn {
      margin-top: 15px;
      padding: 10px;
      background: #1dbf73;
      color: white;
      border: none;
      border-radius: 8px;
      font-weight: bold;
      cursor: pointer;
    }

    .apply-btn:hover {
      background: #159e5b;
    }

    .back {
      margin-top: 30px;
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

<h2>📋 Client Job Requests</h2>

<form method="GET" class="search-form">
  <input type="text" name="search" placeholder="Search..." value="<?= htmlspecialchars($search) ?>">
  <button type="submit">Search</button>
</form>

<div class="requests-grid">
  <?php while ($row = $result->fetch_assoc()): ?>
    <div class="request-card">
      <h3><?= htmlspecialchars($row['title']) ?></h3>
      <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>

      <div class="meta">🧑 Client: <?= htmlspecialchars($row['client_name']) ?></div>
      <div class="meta">📁 Category: <?= htmlspecialchars($row['category']) ?></div>
      <div class="budget">💰 Budget: $<?= number_format($row['budget'], 2) ?></div>

      <?php if (!empty($row['attachment']) && file_exists($row['attachment'])): ?>
        <div class="attachment">📎 <a href="<?= $row['attachment'] ?>" target="_blank">View Attachment</a></div>
      <?php endif; ?>

      <!-- Optional Apply button -->
      <!-- <form method="POST" action="apply_request.php">
        <input type="hidden" name="request_id" value="<?= $row['id'] ?>">
        <button type="submit" class="apply-btn">Apply Now</button>
      </form> -->
    </div>
  <?php endwhile; ?>
</div>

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
