<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: users/login.php");
    exit;
}
$full_name = $_SESSION['username'];
?>

<!DOCTYPE html>
<html lang="sw">
<head>
    <meta charset="UTF-8">
    <title>Freelancer Dashboard</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body, html {
            height: 100%;
            font-family: 'Segoe UI', sans-serif;
            overflow: hidden;
        }

        .hamburger {
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 3;
            cursor: pointer;
        }

        .hamburger img {
            width: 40px;
            height: 40px;
        }

        .sidebar {
            position: fixed;
            top: 0;
            left: -250px;
            width: 250px;
            height: 100%;
            background: linear-gradient(to bottom, #ffb6c1, #98fb98, #87cefa); /* pink > green > blue */
            color: #333;
            padding: 20px;
            transition: left 0.3s ease;
            z-index: 2;
            overflow-y: auto;
        }

        .sidebar.active {
            left: 0;
        }

        .sidebar h2 {
            font-size: 18px;
            margin-bottom: 30px;
        }

        .sidebar ul {
            list-style: none;
            padding-left: 0;
        }

        .sidebar ul li {
            margin: 15px 0;
        }

        .sidebar ul li a {
            color: #333;
            text-decoration: none;
            font-weight: bold;
            padding: 10px;
            display: block;
            background: rgba(255, 255, 255, 0.5);
            border-radius: 8px;
            transition: background 0.3s;
        }

        .sidebar ul li a:hover {
            background: rgba(255, 255, 255, 0.8);
        }

        .marquee {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 50px;
            background: linear-gradient(to right, #ff69b4, #90ee90, #87ceeb);
            color: white;
            display: flex;
            align-items: center;
            overflow: hidden;
            padding-left: 260px;
            font-weight: bold;
            z-index: 1;
        }

        .marquee span {
            white-space: nowrap;
            animation: scroll-left 15s linear infinite;
        }

        @keyframes scroll-left {
            0% { transform: translateX(100%); }
            100% { transform: translateX(-100%); }
        }

        .slideshow {
            position: absolute;
            top: 50px;
            left: 0;
            right: 0;
            bottom: 0;
            z-index: 0;
        }

        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            object-fit: cover;
            animation: fade 30s infinite;
            opacity: 0;
        }

        .slide:nth-child(1) { animation-delay: 0s; }
        .slide:nth-child(2) { animation-delay: 10s; }
        .slide:nth-child(3) { animation-delay: 20s; }

        @keyframes fade {
            0% { opacity: 0; }
            5% { opacity: 1; }
            30% { opacity: 1; }
            35% { opacity: 0; }
            100% { opacity: 0; }
        }

        /* Scrollbar for sidebar */
        .sidebar::-webkit-scrollbar { width: 6px; }
        .sidebar::-webkit-scrollbar-thumb {
            background-color: rgba(0, 0, 0, 0.3);
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <!-- Hamburger Icon -->
    <div class="hamburger" onclick="toggleSidebar()">
        <img src="download (1).png" alt="Menu">
    </div>

    <!-- Sidebar -->
    <div class="sidebar" id="sidebar">
        <h2>Welcome, <?= htmlspecialchars($full_name); ?><br><small>Freelancer</small></h2>
        <ul>
            <li><a href="post_gig.php">➕ Post New Gig</a></li>
            <li><a href="my_gigs.php">📂 My Gigs</a></li>
            <li><a href="view_request.php">📥 View Requests</a></li>
            <li><a href="view_placed_gigs.php">🛒view placed gigs</a></li>
            <li><a href="video_consult.php">🎥 Video Consult</a></li>
            <li><a href="message.php">✉️ Send Message</a></li>
            <li><a href="rate.php">⭐ View Rate</a></li>
            <li><a href="view_payment.php">💰 view payment</a></li>
            <li><a href="chatbot.php">🤖 Chatbot</a></li>
            <li><a href="freelancer_payments.php">💰 Payments</a></li>
            <li><a href="https://chat.openai.com/chat" target="_blank">💬 Ask ChatGPT</a></li>
            <li><a href="../auth/logout.php">🚪 Logout</a></li>
        </ul>
    </div>

    <!-- Marquee -->
    <div class="marquee">
        <span>🚀 Welcome Freelancer — Make Gigs for Your Clients • Earn More • Work Smarter • Shine Brighter 💼✨</span>
    </div>

    <!-- Slideshow Background -->
    <div class="slideshow">
        <img src="slide1..png" class="slide" alt="Slide 1">
        <img src="slide2..png" class="slide" alt="Slide 2">
        <img src="slide3.png" class="slide" alt="Slide 3">
    </div>

    <script>
        function toggleSidebar() {
            document.getElementById('sidebar').classList.toggle('active');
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
