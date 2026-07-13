<?php
session_start();
require '../includes/db_connect.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: ../auth/login.php");
    exit;
}

$current_user = $_SESSION['user_id'];
$role = $_SESSION['role'];

$receiver_id = $_GET['to'] ?? null;
if (!$receiver_id) {
    die("⚠️ Please select a user to chat with via ?to=USER_ID");
}

// Fetch user details for display
$user_stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
$user_stmt->bind_param("i", $receiver_id);
$user_stmt->execute();
$user_result = $user_stmt->get_result();
$receiver = $user_result->fetch_assoc()['username'] ?? 'Unknown';

// Handle message submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $msg = trim($_POST['message']);
    $audio_path = '';

    if (isset($_FILES['audio']) && $_FILES['audio']['name'] !== '') {
        $audio_name = time() . '_audio_' . basename($_FILES['audio']['name']);
        $target = "../uploads/messages/" . $audio_name;
        move_uploaded_file($_FILES['audio']['tmp_name'], $target);
        $audio_path = $target;
    }

    $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, audio_path) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $current_user, $receiver_id, $msg, $audio_path);
    $stmt->execute();
}

// Fetch all messages
$msg_stmt = $conn->prepare("
    SELECT m.*, u.username AS sender_name 
    FROM messages m 
    JOIN users u ON m.sender_id = u.id 
    WHERE (m.sender_id = ? AND m.receiver_id = ?) 
       OR (m.sender_id = ? AND m.receiver_id = ?)
    ORDER BY m.sent_at ASC
");
$msg_stmt->bind_param("iiii", $current_user, $receiver_id, $receiver_id, $current_user);
$msg_stmt->execute();
$messages = $msg_stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Chat with <?= htmlspecialchars($receiver) ?></title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: #f2f2f2;
            display: flex;
            flex-direction: column;
            height: 100vh;
        }

        .chat-header {
            background: #1dbf73;
            color: white;
            padding: 15px;
            font-size: 18px;
            text-align: center;
        }

        .chat-box {
            flex: 1;
            padding: 20px;
            overflow-y: scroll;
        }

        .msg {
            margin-bottom: 15px;
            max-width: 70%;
            padding: 10px 15px;
            border-radius: 10px;
            position: relative;
        }

        .from-me {
            background: #1dbf73;
            color: white;
            margin-left: auto;
            border-bottom-right-radius: 0;
        }

        .from-them {
            background: #fff;
            color: #333;
            margin-right: auto;
            border-bottom-left-radius: 0;
        }

        .msg time {
            display: block;
            font-size: 11px;
            margin-top: 5px;
            opacity: 0.7;
        }

        .chat-input {
            padding: 15px;
            background: #fff;
            display: flex;
            gap: 10px;
            border-top: 1px solid #ddd;
        }

        .chat-input input[type="text"] {
            flex: 1;
            padding: 12px;
            border-radius: 8px;
            border: 1px solid #ccc;
        }

        .chat-input input[type="file"] {
            flex: 0;
        }

        .chat-input button {
            background: #1dbf73;
            border: none;
            color: white;
            padding: 12px 20px;
            border-radius: 8px;
            cursor: pointer;
        }

        audio {
            margin-top: 8px;
            width: 100%;
        }

        .back {
            margin: 15px;
            text-align: center;
        }

        .back a {
            text-decoration: underline;
            color: #1dbf73;
        }
    </style>
</head>
<body>

<div class="chat-header">
    Chat with <?= htmlspecialchars($receiver) ?>
</div>

<div class="chat-box">
    <?php while ($row = $messages->fetch_assoc()): ?>
        <div class="msg <?= $row['sender_id'] == $current_user ? 'from-me' : 'from-them' ?>">
            <strong><?= htmlspecialchars($row['sender_name']) ?>:</strong><br>
            <?= nl2br(htmlspecialchars($row['message'])) ?>

            <?php if (!empty($row['audio_path']) && file_exists($row['audio_path'])): ?>
                <audio controls>
                    <source src="<?= $row['audio_path'] ?>" type="audio/mpeg">
                    Your browser does not support audio playback.
                </audio>
            <?php endif; ?>
            <time><?= date('d M Y h:i A', strtotime($row['sent_at'])) ?></time>
        </div>
    <?php endwhile; ?>
</div>

<form class="chat-input" method="POST" enctype="multipart/form-data">
    <input type="text" name="message" placeholder="Type your message..." required>
    <input type="file" name="audio" accept="audio/*">
    <button type="submit">Send</button>
</form>

<div class="back">
    <a href="../<?= $_SESSION['role'] ?>/dashboard.php">← Back to Dashboard</a>
</div>

</body>
</html>
