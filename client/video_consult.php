<?php
session_start();


// Hakikisha user kaingia
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$appointment_id = $_GET['id'] ?? null;
$room_name = "ConsultRoom_" . ($appointment_id ?? "default");

// Kwa usalama, unaweza kuangalia kama mtumiaji ameruhusiwa kuingia kwenye miadi hii (optional)
?>

<!DOCTYPE html>
<html>
<head>
    <title>Video Consultation</title>
</head>
<body>
<h2>Video Consultation</h2>
<a href="dashboard.php">← Back to Dashboard</a>
<hr>

<iframe 
    src="https://meet.jit.si/<?php echo htmlspecialchars($room_name); ?>" 
    style="width: 100%; height: 600px; border: 0;" 
    allow="camera; microphone; fullscreen; display-capture"
    allowfullscreen>
</iframe>

<p><strong>Note:</strong> Please ensure your camera and microphone are enabled. Share the link below if needed:</p>
<p>Meeting link: <a href="https://meet.jit.si/<?php echo htmlspecialchars($room_name); ?>" target="_blank">
https://meet.jit.si/<?php echo htmlspecialchars($room_name); ?></a></p>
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
