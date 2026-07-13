<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';
$freelancer_id = $_SESSION['user_id'];

// Fetch gigs za freelancer huyu
$stmt = $conn->prepare("SELECT * FROM gigs WHERE freelancer_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $freelancer_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Gigs</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: #f0f2f5;
            font-family: 'Segoe UI', sans-serif;
            margin: 0;
            padding: 40px;
        }

        h2 {
            text-align: center;
            color: #1dbf73;
            margin-bottom: 30px;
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
            overflow: hidden;
            padding: 15px;
        }

        .gig-card img {
            width: 100%;
            height: auto;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 10px;
        }

        .gig-card video {
            width: 100%;
            height: auto;
            margin-top: 10px;
            border-radius: 8px;
        }

        .gig-card h3 {
            margin: 10px 0 5px;
            color: #333;
        }

        .gig-card p {
            font-size: 14px;
            color: #555;
        }

        .gig-card .price {
            color: #1dbf73;
            font-weight: bold;
            margin-top: 10px;
        }

        .topbar {
            text-align: center;
            margin-bottom: 25px;
        }

        .topbar a {
            background: #1dbf73;
            color: white;
            padding: 10px 20px;
            text-decoration: none;
            border-radius: 8px;
            font-weight: bold;
        }

        .topbar a:hover {
            background: #159e5b;
        }
    </style>
</head>
<body>

    <div class="topbar">
        <a href="dashboard.php">← Back to Dashboard</a>
    </div>

    <h2>My Gigs</h2>

    <div class="gig-grid">
        <?php while ($row = $result->fetch_assoc()): ?>
            <div class="gig-card">
                <?php if (!empty($row['image']) && file_exists($row['image'])): ?>
                    <img src="<?= $row['image']; ?>" alt="Gig Image">
                <a href="edit_gig.php?id=<?= $row['id'] ?>">✏️ Edit</a> |
<a href="delete_gig.php?id=<?= $row['id'] ?>" onclick="return confirm('⚠️ Are you sure you want to delete this gig?');" style="color:red;">🗑️ Delete</a>

                    <?php endif; ?>
                

                <h3><?= htmlspecialchars($row['title']) ?></h3>
                <p><?= htmlspecialchars($row['description']) ?></p>
                <div class="price">$<?= number_format($row['price'], 2) ?></div>
<a href="edit_gig.php?id=<?= $row['id'] ?>">✏️ Edit</a> |
<a href="delete_gig.php?id=<?= $row['id'] ?>" onclick="return confirm('⚠️ Are you sure you want to delete this gig?');" style="color:red;">🗑️ Delete</a>


                <?php if (!empty($row['video']) && file_exists($row['video'])): ?>
                    <video controls>
                        <source src="<?= $row['video']; ?>" type="video/mp4">
                        Your browser does not support video.
                    </video>
                    <a href="edit_gig.php?id=<?= $row['id'] ?>">✏️ Edit</a> |
<a href="delete_gig.php?id=<?= $row['id'] ?>" onclick="return confirm('⚠️ Are you sure you want to delete this gig?');" style="color:red;">🗑️ Delete</a>


                <?php endif; ?>
            </div>
        <?php endwhile; ?>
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
