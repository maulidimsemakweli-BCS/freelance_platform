<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

$client_id = $_SESSION['user_id'];
$request_id = $_GET['id'] ?? 0;

// Fetch existing request
$stmt = $conn->prepare("SELECT * FROM requests WHERE id = ? AND client_id = ?");
$stmt->bind_param("ii", $request_id, $client_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    die("⚠️ Request not found or not yours.");
}

$request = $result->fetch_assoc();

// Update on form submit
$success = $error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $budget = floatval($_POST['budget']);
    $attachment = $request['attachment']; // default old attachment

    // Handle file upload
    if (!empty($_FILES['attachment']['name'])) {
        $filename = time() . '_' . basename($_FILES['attachment']['name']);
        $target = "../uploads/requests/" . $filename;
        if (!file_exists("../uploads/requests")) mkdir("../uploads/requests", 0777, true);
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target)) {
            $attachment = $target;
        }
    }

    $update = $conn->prepare("UPDATE requests SET title=?, description=?, category=?, budget=?, attachment=? WHERE id=? AND client_id=?");
    $update->bind_param("sssdsii", $title, $description, $category, $budget, $attachment, $request_id, $client_id);

    if ($update->execute()) {
        $success = "✅ Request updated successfully!";
        // Refresh data
        $request = [
            'title' => $title,
            'description' => $description,
            'category' => $category,
            'budget' => $budget,
            'attachment' => $attachment
        ];
    } else {
        $error = "❌ Update failed: " . $update->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Edit Request</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f4f4;
      padding: 40px;
    }

    .container {
      max-width: 600px;
      margin: auto;
      background: white;
      padding: 30px;
      border-radius: 12px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.1);
    }

    h2 {
      text-align: center;
      color: #1dbf73;
      margin-bottom: 20px;
    }

    label {
      display: block;
      margin-top: 15px;
      font-weight: bold;
    }

    input, textarea, select {
      width: 100%;
      padding: 12px;
      border: 1px solid #ccc;
      border-radius: 8px;
      margin-top: 5px;
      font-size: 15px;
    }

    button {
      margin-top: 25px;
      padding: 12px;
      width: 100%;
      background: #1dbf73;
      color: white;
      font-weight: bold;
      font-size: 16px;
      border: none;
      border-radius: 8px;
      cursor: pointer;
    }

    .message {
      text-align: center;
      font-weight: bold;
      margin-top: 15px;
    }

    .success { color: #1dbf73; }
    .error { color: #e74c3c; }

    .back {
      margin-top: 20px;
      text-align: center;
    }

    .back a {
      color: #1dbf73;
      text-decoration: none;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>✏️ Edit Job Request</h2>

  <?php if ($success): ?>
    <div class="message success"><?= $success ?></div>
  <?php elseif ($error): ?>
    <div class="message error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <label>Title:</label>
    <input type="text" name="title" required value="<?= htmlspecialchars($request['title']) ?>">

    <label>Description:</label>
    <textarea name="description" rows="5" required><?= htmlspecialchars($request['description']) ?></textarea>

    <label>Category:</label>
    <select name="category" required>
      <option value="">-- Select Category --</option>
      <?php
      $categories = ['Design', 'Writing', 'Programming', 'Marketing', 'Other'];
      foreach ($categories as $cat) {
        $selected = ($request['category'] === $cat) ? 'selected' : '';
        echo "<option value='$cat' $selected>$cat</option>";
      }
      ?>
    </select>

    <label>Budget ($):</label>
    <input type="number" step="0.01" name="budget" required value="<?= htmlspecialchars($request['budget']) ?>">

    <label>Current Attachment:</label><br>
    <?php if (!empty($request['attachment']) && file_exists($request['attachment'])): ?>
      <a href="<?= $request['attachment'] ?>" target="_blank">📎 View Attachment</a><br><br>
    <?php else: ?>
      <span>No file attached</span><br><br>
    <?php endif; ?>

    <label>Change Attachment (optional):</label>
    <input type="file" name="attachment" accept="image/*,application/pdf">

    <button type="submit">Update Request</button>
  </form>

  <div class="back">
    <a href="view_requests.php">← Back to My Requests</a>
  </div>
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
</body>
</html>
