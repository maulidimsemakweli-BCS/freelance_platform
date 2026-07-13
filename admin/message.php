<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

$admin_id = $_SESSION['user_id'];
$receiver_id = $_GET['to'] ?? 0;
$success = $error = '';

$receiver_username = 'Select User';
if ($receiver_id) {
    $stmt = $conn->prepare("SELECT username FROM users WHERE id = ?");
    $stmt->bind_param("i", $receiver_id);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows) {
        $receiver_username = $result->fetch_assoc()['username'];
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $receiver_id = intval($_POST['receiver_id']);
    $text = trim($_POST['message'] ?? '');
    $audio_path = '';

    if (!empty($_POST['recorded_audio'])) {
        $audio_data = $_POST['recorded_audio'];
        $decoded = explode(",", $audio_data, 2)[1];
        $binary = base64_decode($decoded);

        $filename = time() . "_voice.webm";
        $save_path = "../uploads/messages/" . $filename;
        if (!file_exists("../uploads/messages/")) mkdir("../uploads/messages/", 0777, true);
        file_put_contents($save_path, $binary);
        $audio_path = $save_path;
    }

    if (!empty($text) || !empty($audio_path)) {
        $stmt = $conn->prepare("INSERT INTO messages (sender_id, receiver_id, message, audio_path) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("iiss", $admin_id, $receiver_id, $text, $audio_path);
        if ($stmt->execute()) {
            header("Location: message.php?to=$receiver_id&sent=1");
            exit;
        } else {
            $error = "\u274C Failed to send message.";
        }
    }
}

if (isset($_GET['sent'])) {
    $success = "\u2705 Message sent!";
}

$msg_query = $conn->prepare("
    SELECT m.*, u.username AS sender_name 
    FROM messages m
    JOIN users u ON m.sender_id = u.id
    WHERE (m.sender_id = ? AND m.receiver_id = ?) 
       OR (m.sender_id = ? AND m.receiver_id = ?)
    ORDER BY m.sent_at ASC
");
$msg_query->bind_param("iiii", $admin_id, $receiver_id, $receiver_id, $admin_id);
$msg_query->execute();
$messages = $msg_query->get_result();

$users = $conn->query("SELECT id, username, role FROM users WHERE id != $admin_id");
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="UTF-8">
  <title>Admin Messages</title>
  <style>
    body { font-family: sans-serif; background: #f4f4f4; padding: 30px; }
    .container { max-width: 700px; margin: auto; background: white; padding: 20px; border-radius: 10px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    h2 { color: #1dbf73; text-align: center; }
    .messages { max-height: 400px; overflow-y: auto; padding: 10px; margin-bottom: 20px; border: 1px solid #ddd; border-radius: 8px; background: #fafafa; }
    .msg { margin-bottom: 15px; padding: 10px; border-radius: 8px; background: #e0ffe8; }
    .msg.self { background: #d0eaff; text-align: right; }
    .msg p { margin: 5px 0; }
    .form label { font-weight: bold; display: block; margin-top: 10px; }
    .form textarea { width: 100%; height: 80px; padding: 10px; margin-top: 5px; }
    .form select, .form input[type="file"] { margin-top: 5px; width: 100%; }
    .form button { margin-top: 15px; padding: 10px; background: #1dbf73; color: white; border: none; font-weight: bold; width: 100%; border-radius: 6px; cursor: pointer; }
    .success { color: green; font-weight: bold; text-align: center; }
    .error { color: red; font-weight: bold; text-align: center; }
    audio { margin-top: 5px; width: 100%; }
  </style>
</head>
<body>
<div class="container">
  <h2>\ud83d\udcac Chat with <?= htmlspecialchars($receiver_username) ?> (ID: <?= $receiver_id ?>)</h2>

  <?php if ($success): ?><div class="success"><?= $success ?></div><?php endif; ?>
  <?php if ($error): ?><div class="error"><?= $error ?></div><?php endif; ?>

  <div class="messages">
    <?php while ($msg = $messages->fetch_assoc()): ?>
      <div class="msg <?= $msg['sender_id'] == $admin_id ? 'self' : '' ?>">
        <strong><?= htmlspecialchars($msg['sender_name']) ?>:</strong><br>
        <?php if (!empty($msg['message'])): ?>
          <p><?= nl2br(htmlspecialchars($msg['message'])) ?></p>
        <?php endif; ?>
        <?php if (!empty($msg['audio_path']) && file_exists($msg['audio_path'])): ?>
          <audio controls>
            <source src="<?= $msg['audio_path'] ?>" type="audio/webm">
            Your browser does not support audio.
          </audio>
        <?php endif; ?>
        <small><em><?= date("d M Y h:i A", strtotime($msg['sent_at'])) ?></em></small>
      </div>
    <?php endwhile; ?>
  </div>

  <form method="POST" class="form">
    <label>Choose Recipient:</label>
    <select name="receiver_id" onchange="location.href='?to='+this.value">
      <option value="">-- Select User --</option>
      <?php while ($user = $users->fetch_assoc()): ?>
        <option value="<?= $user['id'] ?>" <?= $user['id'] == $receiver_id ? 'selected' : '' ?>><?= htmlspecialchars($user['username']) ?> (<?= $user['role'] ?>)</option>
      <?php endwhile; ?>
    </select>

    <label>Type Message:</label>
    <textarea name="message" placeholder="Write something..."></textarea>

    <label>Or Record Voice:</label>
    <div>
      <button type="button" onclick="startRecording()">\ud83c\udfa4 Start</button>
      <button type="button" onclick="stopRecording()" disabled>\u23f9\ufe0f Stop</button>
      <audio id="playback" controls style="display:none;"></audio>
    </div>
    <input type="hidden" name="recorded_audio" id="recorded_audio">

    <button type="submit">Send</button>
  </form>
  <p style="text-align:center;"><a href="dashboard.php">\u2190 Back to Dashboard</a></p>
</div>

<script>
let mediaRecorder;
let audioChunks = [];

function startRecording() {
  audioChunks = [];
  navigator.mediaDevices.getUserMedia({ audio: true })
    .then(stream => {
      mediaRecorder = new MediaRecorder(stream);
      mediaRecorder.start();
      document.querySelector('button[onclick="startRecording()"]')?.setAttribute('disabled', true);
      document.querySelector('button[onclick="stopRecording()"]')?.removeAttribute('disabled');

      mediaRecorder.addEventListener("dataavailable", event => {
        audioChunks.push(event.data);
      });

      mediaRecorder.addEventListener("stop", () => {
        const audioBlob = new Blob(audioChunks, { type: 'audio/webm' });
        const audioUrl = URL.createObjectURL(audioBlob);
        document.getElementById('playback').src = audioUrl;
        document.getElementById('playback').style.display = "block";

        const reader = new FileReader();
        reader.readAsDataURL(audioBlob);
        reader.onloadend = function () {
          document.getElementById('recorded_audio').value = reader.result;
        };
      });
    });
}

function stopRecording() {
  mediaRecorder.stop();
  document.querySelector('button[onclick="startRecording()"]')?.removeAttribute('disabled');
  document.querySelector('button[onclick="stopRecording()"]')?.setAttribute('disabled', true);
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
