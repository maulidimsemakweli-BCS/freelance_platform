<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

$freelancer_id = $_SESSION['user_id'];
$gig_id = $_GET['id'] ?? 0;
$error = '';
$success = '';

// Fetch gig
$stmt = $conn->prepare("SELECT * FROM gigs WHERE id = ? AND freelancer_id = ?");
$stmt->bind_param("ii", $gig_id, $freelancer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p style='color:red; text-align:center;'>⚠️ Gig not found or not yours.</p>";
    exit;
}

$gig = $result->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title']);
    $description = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $category = $_POST['category'];

    $new_image_path = $gig['image'];
    $new_video_path = $gig['video'];

    // Upload new image if exists
    if (!empty($_FILES['image']['name'])) {
        $img = $_FILES['image'];
        $new_image_path = "../uploads/" . time() . '_img_' . basename($img['name']);
        move_uploaded_file($img['tmp_name'], $new_image_path);
    }

    // Upload new video if exists
    if (!empty($_FILES['video']['name'])) {
        $vid = $_FILES['video'];
        $new_video_path = "../uploads/" . time() . '_vid_' . basename($vid['name']);
        move_uploaded_file($vid['tmp_name'], $new_video_path);
    }

    $stmt = $conn->prepare("UPDATE gigs SET title=?, description=?, price=?, category=?, image=?, video=? WHERE id=? AND freelancer_id=?");
    $stmt->bind_param("ssdsssii", $title, $description, $price, $category, $new_image_path, $new_video_path, $gig_id, $freelancer_id);

    if ($stmt->execute()) {
        $success = "✔️ Gig updated successfully!";
        // Refresh gig data
        $gig = [
            'title' => $title,
            'description' => $description,
            'price' => $price,
            'category' => $category,
            'image' => $new_image_path,
            'video' => $new_video_path,
        ];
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
    <title>Edit Gig</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: #f7f7f7;
            font-family: 'Segoe UI', sans-serif;
            padding: 40px;
        }

        .container {
            max-width: 600px;
            margin: auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.1);
            padding: 30px;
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
            margin-top: 5px;
            border-radius: 8px;
            border: 1px solid #ccc;
            font-size: 15px;
        }

        button {
            margin-top: 20px;
            padding: 12px;
            width: 100%;
            background-color: #1dbf73;
            border: none;
            border-radius: 8px;
            color: white;
            font-size: 16px;
            cursor: pointer;
        }

        button:hover {
            background-color: #159e5b;
        }

        .message {
            margin: 10px 0;
            font-weight: bold;
            text-align: center;
        }

        .error { color: #d33; }
        .success { color: #1dbf73; }

        img, video {
            width: 100%;
            max-height: 220px;
            margin-top: 10px;
            border-radius: 10px;
        }

        .back {
            margin-top: 25px;
            text-align: center;
        }

        .back a {
            text-decoration: underline;
            color: #1dbf73;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Edit Gig</h2>

    <?php if ($error): ?>
        <div class="message error"><?= $error ?></div>
    <?php endif; ?>
    <?php if ($success): ?>
        <div class="message success"><?= $success ?></div>
    <?php endif; ?>

    <form method="POST" enctype="multipart/form-data">
        <label>Title:</label>
        <input type="text" name="title" value="<?= htmlspecialchars($gig['title']) ?>" required>

        <label>Description:</label>
        <textarea name="description" rows="5" required><?= htmlspecialchars($gig['description']) ?></textarea>

        <label>Price ($):</label>
        <input type="number" step="0.01" name="price" value="<?= $gig['price'] ?>" required>

        <label>Category:</label>
        <select name="category" required>
            <option value="">-- Select Category --</option>
            <?php
            $categories = ['Design', 'Writing', 'Programming', 'Marketing', 'Video Editing'];
            foreach ($categories as $cat) {
                $selected = $gig['category'] === $cat ? 'selected' : '';
                echo "<option value='$cat' $selected>$cat</option>";
            }
            ?>
        </select>

        <label>Current Image:</label>
        <?php if ($gig['image'] && file_exists($gig['image'])): ?>
            <img src="<?= $gig['image'] ?>" alt="Current Image">
        <?php endif; ?>
        <input type="file" name="image" accept="image/*">

        <label>Current Video:</label>
        <?php if ($gig['video'] && file_exists($gig['video'])): ?>
            <video controls>
                <source src="<?= $gig['video'] ?>" type="video/mp4">
            </video>
        <?php endif; ?>
        <input type="file" name="video" accept="video/*">

        <button type="submit">Update Gig</button>
    </form>

    <div class="back">
        <a href="my_gigs.php">← Back to My Gigs</a>
    </div>
</div>
</body>
</html>
