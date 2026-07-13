<?php
session_start();
require '../includes/db_connect.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

$client_id = $_SESSION['user_id'];
$message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $freelancer_id = intval($_POST['freelancer_id']);
    $rating = intval($_POST['rating']);
    $comment = trim($_POST['comment']);

    // Hakikisha rating iko ndani ya range
    if ($rating < 1 || $rating > 5) {
        $message = "\u26A0\uFE0F Rating should be between 1 and 5.";
    } else {
        $stmt = $conn->prepare("INSERT INTO ratings (client_id, freelancer_id, rating, comment) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiis", $client_id, $freelancer_id, $rating, $comment);
        if ($stmt->execute()) {
            $message = "\u2705 Thank you for rating!";
        } else {
            $message = "\u274C Failed to submit rating.";
        }
    }
}

// Fetch freelancers for dropdown
$freelancers = $conn->query("SELECT id, username FROM users WHERE role = 'freelancer'");
?>
<!DOCTYPE html>
<html>
<head>
    <title>Rate a Freelancer</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f2f2f2; padding: 40px; }
        .container { max-width: 600px; margin: auto; background: white; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #1dbf73; }
        label { display: block; margin-top: 15px; font-weight: bold; }
        select, input[type=number], textarea { width: 100%; padding: 10px; margin-top: 5px; border: 1px solid #ccc; border-radius: 6px; }
        button { margin-top: 20px; background-color: #1dbf73; color: white; padding: 10px 15px; border: none; border-radius: 6px; font-weight: bold; cursor: pointer; }
        button:hover { background-color: #17a865; }
        .msg { text-align: center; margin-top: 15px; font-weight: bold; }
        a { display: block; margin-top: 20px; text-align: center; color: #1dbf73; text-decoration: none; }
    </style>
</head>
<body>
<div class="container">
    <h2>🌟 Rate a Freelancer</h2>
    <?php if ($message): ?>
        <p class="msg"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>
    <form method="POST">
        <label for="freelancer_id">Choose Freelancer:</label>
        <select name="freelancer_id" required>
            <option value="">-- Select --</option>
            <?php while ($f = $freelancers->fetch_assoc()): ?>
                <option value="<?= $f['id'] ?>"><?= htmlspecialchars($f['username']) ?></option>
            <?php endwhile; ?>
        </select>

        <label for="rating">Rating (1 - 5):</label>
        <input type="number" name="rating" min="1" max="5" required>

        <label for="comment">Comment (optional):</label>
        <textarea name="comment" rows="4"></textarea>

        <button type="submit">Submit Rating</button>
    </form>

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
