<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';
$client_id = $_SESSION['user_id'];

$stmt = $conn->prepare("SELECT * FROM requests WHERE client_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $client_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Job Requests</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      background: #f7f7f7;
      font-family: 'Segoe UI', sans-serif;
      padding: 40px;
    }

    h2 {
      text-align: center;
      color: #1dbf73;
      margin-bottom: 30px;
    }

    .requests-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(350px, 1fr));
      gap: 25px;
    }

    .request-card {
      background: white;
      padding: 20px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.05);
      position: relative;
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

    .attachment a {
      text-decoration: none;
      color: #3498db;
      font-size: 14px;
    }

    .actions {
      margin-top: 15px;
    }

    .actions a {
      display: inline-block;
      margin-right: 10px;
      text-decoration: none;
      color: white;
      padding: 8px 12px;
      border-radius: 6px;
      font-size: 14px;
    }

    .edit-btn {
      background: #3498db;
    }

    .delete-btn {
      background: #e74c3c;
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

<h2>📌 My Job Requests</h2>
<?php if (isset($_GET['deleted'])): ?>
  <p style="text-align:center; color:green; font-weight:bold;">✅ Request deleted successfully.</p>
<?php endif; ?>

<div class="requests-grid">
  <?php if ($result->num_rows > 0): ?>
    <?php while ($row = $result->fetch_assoc()): ?>
      <div class="request-card">
        <h3><?= htmlspecialchars($row['title']) ?></h3>
        <p><?= nl2br(htmlspecialchars($row['description'])) ?></p>
        <div class="meta">📁 Category: <?= htmlspecialchars($row['category']) ?></div>
        <div class="budget">💰 Budget: $<?= number_format($row['budget'], 2) ?></div>
        <div class="meta">🕒 Posted: <?= date('d M Y h:i A', strtotime($row['created_at'])) ?></div>

       <?php if (!empty($row['attachment']) && file_exists($row['attachment'])): ?>
  <div class="attachment">📎 
    <a href="#" onclick="showModal('<?= $row['attachment'] ?>'); return false;">View Attachment</a>
  </div>
<?php endif; ?>

        <div class="actions">
          <a href="edit_request.php?id=<?= $row['id'] ?>" class="edit-btn">✏️ Edit</a>
          <a href="delete_request.php?id=<?= $row['id'] ?>" class="delete-btn" onclick="return confirm('⚠️ Are you sure you want to delete this request?');">🗑️ Delete</a>
        </div>
      </div>
    <?php endwhile; ?>
  <?php else: ?>
    <p style="text-align:center; font-weight:bold;">⚠️ You haven't posted any requests yet.</p>
  <?php endif; ?>
</div>

<div class="back">
  <a href="dashboard.php">← Back to Dashboard</a>
</div>

<!-- Modal HTML -->
<div id="imgModal" style="display:none; position:fixed; top:0; left:0; width:100%; height:100%; background:rgba(0,0,0,0.8); justify-content:center; align-items:center; z-index:9999;">
  <span onclick="closeModal()" style="position:absolute; top:20px; right:30px; color:white; font-size:28px; cursor:pointer;">✖</span>
  <img id="modalImage" src="" style="max-width:90%; max-height:80%; border-radius:12px;">
</div>

<script>
  function showModal(imagePath) {
    document.getElementById('modalImage').src = imagePath;
    document.getElementById('imgModal').style.display = 'flex';
  }
  function closeModal() {
    document.getElementById('imgModal').style.display = 'none';
  }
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
