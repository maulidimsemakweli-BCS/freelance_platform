<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $freelancer_id = $_SESSION['user_id'];
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'];

    // Handle uploads
    $image = $_FILES['image'];
    $video = $_FILES['video'];

    $image_path = '';
    $video_path = '';

    $upload_dir = "../uploads/";
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    // Save image
    if ($image['name'] !== '') {
        $image_path = $upload_dir . time() . '_img_' . basename($image['name']);
        move_uploaded_file($image['tmp_name'], $image_path);
    }

    // Save video
    if ($video['name'] !== '') {
        $video_path = $upload_dir . time() . '_vid_' . basename($video['name']);
        move_uploaded_file($video['tmp_name'], $video_path);
    }

    // Insert gig
    $stmt = $conn->prepare("INSERT INTO gigs (freelancer_id, title, description, price, category, image, video) VALUES (?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("issdsss", $freelancer_id, $title, $description, $price, $category, $image_path, $video_path);

    if ($stmt->execute()) {
        $success = "✔️ Gig imeongezwa kikamilifu!";
    } else {
        $error = "❌ Error: " . $stmt->error;
    }

    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Post a New Gig</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: linear-gradient(to right, #1dbf73, #0f8c4c);
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: flex-start;
            min-height: 100vh;
            padding-top: 50px;
        }

        .gig-form {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: 16px;
            max-width: 600px;
            width: 100%;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        h2 {
            margin-bottom: 20px;
            text-align: center;
        }

        input, textarea, select {
            width: 100%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #fff;
            color: #1dbf73;
            border: none;
            font-weight: bold;
            font-size: 16px;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #1dbf73;
            color: white;
        }

        .message {
            font-weight: bold;
            margin: 15px 0;
            text-align: center;
        }

        .error { color: #ffdddd; }
        .success { color: #d2f8d2; }

        label {
            font-weight: bold;
            display: block;
            margin-top: 10px;
        }

        .back {
            text-align: center;
            margin-top: 20px;
        }

        .back a {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="gig-form">
        <h2>Post a New Gig</h2>

        <?php if ($error): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="message success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST" enctype="multipart/form-data">
            <label>Title:</label>
            <input type="text" name="title" required>

            <label>Description:</label>
            <textarea name="description" rows="5" required></textarea>

            <label>Price ($):</label>
            <input type="number" name="price" step="0.01" required>

            <label>Category:</label>
            <select name="category" required>
                <option value="">-- Select Category --</option>
                <option value="Design">Design</option>
                <option value="Writing">Writing</option>
                <option value="Programming">Programming</option>
                <option value="Marketing">Marketing</option>
                <option value="Video Editing">Video Editing</option>
            </select>

            <label>Upload Image:</label>
            <input type="file" name="image" accept="image/*">

            <label>Upload Video:</label>
            <input type="file" name="video" accept="video/*">

            <button type="submit">Post Gig</button>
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
