<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Customer Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <style>
    * { box-sizing: border-box; margin: 0; padding: 0; }
    body {
      font-family: 'Segoe UI', sans-serif;
      background: #f4f4f4;
      overflow-x: hidden;
      overflow-y: auto;
    }

    /* Marquee */
    .marquee {
      background: #1dbf73;
      color: white;
      padding: 14px;
      font-size: 18px;
      font-weight: bold;
      text-align: center;
      position: relative;
      overflow: hidden;
      height: 50px;
    }

    .marquee span {
      display: inline-block;
      position: absolute;
      white-space: nowrap;
      animation: marqueeMove 15s linear infinite;
    }

    @keyframes marqueeMove {
      0% { left: 100%; }
      100% { left: -100%; }
    }

    /* Menu button */
    .menu-toggle {
      position: fixed;
      top: 15px;
      right: 20px;
      z-index: 1000;
      background: none;
      border: none;
      cursor: pointer;
    }

    .menu-toggle img {
      width: 32px;
      height: 32px;
    }

    /* Sidebar menu */
    .menu {
      position: fixed;
      right: -250px;
      top: 0;
      height: 100%;
      width: 250px;
      background: #1dbf73;
      color: white;
      padding-top: 60px;
      transition: right 0.3s ease;
      z-index: 999;
      overflow-y: auto;
    }

    .menu.active {
      right: 0;
    }

    .menu a {
      display: block;
      padding: 15px 25px;
      text-decoration: none;
      color: white;
      font-size: 16px;
    }

    .menu a:hover {
      background: #159d5b;
    }

    /* Slideshow */
    .slideshow {
      max-width: 100%;
      height: 600px;
      margin-top: 0px;
      position: relative;
      overflow: hidden;
      border-radius: 16px;
      box-shadow: 0 10px 20px rgba(0,0,0,0.2);
    }

    .slide {
      display: none;
      width: 100%;
      height: 100%;
    }

    .slide img {
      width: 100%;
      height: 100%;
      object-fit: cover;
    }

    .center-btn {
      display: block;
      width: fit-content;
      margin: 40px auto;
      padding: 12px 20px;
      background-color: #1dbf73;
      color: white;
      border: none;
      border-radius: 6px;
      font-size: 16px;
      font-weight: bold;
      text-decoration: none;
      cursor: pointer;
    }
    .center-btn:hover {
      background-color: #159d5b;
    }
  </style>
</head>
<body>

<!-- Marquee -->
<div class="marquee">
  <span>👋 Welcome, dear client! Thank you for using our service — Enjoy working with a top freelancer!</span>
</div>

<!-- Hamburger menu button -->
<button class="menu-toggle" onclick="toggleMenu()">
  <img src="download (1).png" alt="menu icon">
</button>

<!-- Menu -->
<div class="menu" id="menu">
  <a href="dashboard.php">🏠 Dashboard</a>
  <a href="browse_gigs.php">🛍️ Browse Gigs</a>
  <a href="my_placed_Gigs.php">📦 My placed Gigs</a>
  <a href="post_request.php">📝 Post Request</a>
  <a href="view_requests.php">📄 Your Requests</a>
  <a href="message.php">💬 Messages</a>
  <a href="payment.php">💳 Make Payment</a>
  <a href="payment_history.php">📜 Payment History</a>
  <a href="rate_freelancer.php">⭐ Rate Freelancer</a>
  <a href="rate.php">⭐ View Ratings</a>
  <a href="video_consult.php">🗂️ Video consult</a>
  <a href="chatgpt_link.php">🤖 Chatbot Assistant</a>
  <a href="https://chat.openai.com/chat" target="_blank">🤖 Ask ChatGPT</a>
  <a href="../auth/logout.php">🚪 Logout</a>
</div>

<!-- Slideshow -->
<div class="slideshow">
  <div class="slide"><img src="slide1.png" alt="Slide 1"></div>
  <div class="slide"><img src="slidee2.png" alt="Slide 2"></div>
  <div class="slide"><img src="slide3.png" alt="Slide 3"></div>
</div>

<!-- ChatGPT Access Button -->
<a class="center-btn" href="https://chat.openai.com/chat" target="_blank">💬 Open ChatGPT in New Tab</a>

<script>
  function toggleMenu() {
    document.getElementById("menu").classList.toggle("active");
  }

  let slideIndex = 0;
  const slides = document.getElementsByClassName("slide");

  function showSlides() {
    for (let i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";
    }
    slideIndex++;
    if (slideIndex > slides.length) slideIndex = 1;
    slides[slideIndex - 1].style.display = "block";
    setTimeout(showSlides, 3000);
  }

  showSlides();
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
