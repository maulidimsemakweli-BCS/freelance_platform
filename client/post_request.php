<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';
$client_id = $_SESSION['user_id'];
$success = $error = '';

// On form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $category = $_POST['category'];
    $budget = floatval($_POST['budget']);
    $attachment = '';

    // Upload attachment if available
    if (!empty($_FILES['attachment']['name'])) {
        $filename = time() . '_' . basename($_FILES['attachment']['name']);
        $target = "../uploads/requests/" . $filename;
        if (!file_exists("../uploads/requests")) mkdir("../uploads/requests", 0777, true);
        if (move_uploaded_file($_FILES['attachment']['tmp_name'], $target)) {
            $attachment = $target;
        }
    }

    $stmt = $conn->prepare("INSERT INTO requests (client_id, title, description, category, budget, attachment) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("isssds", $client_id, $title, $description, $category, $budget, $attachment);

    if ($stmt->execute()) {
        $success = "✅ Request posted successfully!";
    } else {
        $error = "❌ Error: " . $stmt->error;
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Post a Request</title>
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

    button:hover {
      background: #159e5b;
    }

    .message {
      text-align: center;
      font-weight: bold;
      margin-top: 15px;
    }

    .success { color: #1dbf73; }
    .error { color: #e74c3c; }

    .back {
      text-align: center;
      margin-top: 20px;
    }

    .back a {
      color: #1dbf73;
      text-decoration: none;
    }
  </style>
</head>
<body>

<div class="container">
  <h2>📨 Post a Job Request</h2>

  <?php if ($success): ?>
    <div class="message success"><?= $success ?></div>
  <?php elseif ($error): ?>
    <div class="message error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST" enctype="multipart/form-data">
    <label>Title:</label>
    <input type="text" name="title" required>

    <label>Description:</label>
    <textarea name="description" rows="5" required></textarea>

    <label>Category:</label>
    <select name="category" required>
      <option value="">-- Select Category --</option>
      <option value="Design">Design</option>
      <option value="Writing">Writing</option>
      <option value="Programming">Programming</option>
      <option value="Marketing">Marketing</option>
      <option value="Other">Other</option>
    </select>

    <label>Budget ($):</label>
    <input type="number" step="0.01" name="budget" required>

    <label>Attachment (Optional):</label>
    <input type="file" name="attachment" accept="image/*,application/pdf">

    <button type="submit">Post Request</button>
  </form>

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
