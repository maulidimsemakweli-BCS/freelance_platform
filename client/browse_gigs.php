<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

// Handle search
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

if ($search !== '') {
  $sql = "
    SELECT gigs.*, users.username AS freelancer_name 
    FROM gigs 
    JOIN users ON gigs.freelancer_id = users.id
    WHERE gigs.title LIKE ?
    ORDER BY gigs.created_at DESC
  ";
  $stmt = $conn->prepare($sql);
  $param = "%{$search}%";
  $stmt->bind_param("s", $param);
  $stmt->execute();
  $result = $stmt->get_result();
} else {
  $sql = "
    SELECT gigs.*, users.username AS freelancer_name 
    FROM gigs 
    JOIN users ON gigs.freelancer_id = users.id
    ORDER BY gigs.created_at DESC
  ";
  $result = $conn->query($sql);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Browse Gigs</title>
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
    .search-bar {
      text-align: center;
      margin-bottom: 25px;
    }
    .search-bar input[type="text"] {
      padding: 10px;
      width: 300px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-right: 10px;
    }
    .search-bar button {
      padding: 10px 20px;
      background-color: #1dbf73;
      color: white;
      border: none;
      border-radius: 8px;
      cursor: pointer;
      font-weight: bold;
    }
    .gig-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 25px;
    }
    .gig-card {
      background: white;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
      padding: 20px;
      display: flex;
      flex-direction: column;
    }
    .gig-card img {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 8px;
      margin-bottom: 10px;
    }
    .gig-card h3 {
      margin: 10px 0 5px;
      color: #333;
    }
    .gig-card p {
      font-size: 14px;
      color: #555;
      flex-grow: 1;
    }
    .freelancer {
      color: #888;
      font-size: 13px;
      margin-top: 10px;
    }
    .price {
      color: #1dbf73;
      font-weight: bold;
      font-size: 16px;
      margin-top: 10px;
    }
    .order-btn {
      margin-top: 15px;
      padding: 10px;
      background: #1dbf73;
      color: white;
      text-align: center;
      border: none;
      border-radius: 8px;
      text-decoration: none;
      font-weight: bold;
      cursor: pointer;
    }
    .order-btn:hover {
      background: #159e5b;
    }
    .back {
      margin-top: 25px;
      text-align: center;
    }
    .back a {
      color: #1dbf73;
      text-decoration: none;
      font-weight: bold;
    }
  </style>
</head>
<body>

<h2>🛍️ Browse Available Gigs</h2>
<div class="search-bar">
  <form method="GET">
    <input type="text" name="search" placeholder="Search gig titles..." value="<?= htmlspecialchars($search) ?>">
    <button type="submit">Search</button>
  </form>
</div>

<div class="gig-grid">
  <?php while ($gig = $result->fetch_assoc()): ?>
    <div class="gig-card">
      <?php if (!empty($gig['image']) && file_exists($gig['image'])): ?>
        <img src="<?= $gig['image'] ?>" alt="Gig Image">
      <?php endif; ?>
      <h3><?= htmlspecialchars($gig['title']) ?></h3>
      <p><?= htmlspecialchars($gig['description']) ?></p>
      <div class="freelancer">By: <?= htmlspecialchars($gig['freelancer_name']) ?></div>
      <div class="price">$<?= number_format($gig['price'], 2) ?></div>
      <form method="POST" action="place_order.php">
        <input type="hidden" name="gig_id" value="<?= $gig['id'] ?>">
        <button class="order-btn" type="submit">Gigs Now</button>
      </form>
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
