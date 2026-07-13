<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Admin Dashboard</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    * {
      box-sizing: border-box;
      margin: 0; padding: 0;
    }

    body {
      font-family: 'Segoe UI', sans-serif;
      display: flex;
      height: 100vh;
      overflow: hidden;
      background: #f4f4f4;
    }

    /* Sidebar */
    .sidebar {
      width: 240px;
      background: #1dbf73;
      color: white;
      padding-top: 20px;
      position: fixed;
      top: 0;
      left: 0;
      height: 100%;
      box-shadow: 2px 0 10px rgba(0,0,0,0.1);
    }

    .sidebar h2 {
      text-align: center;
      margin-bottom: 30px;
      font-size: 22px;
      font-weight: bold;
    }

    .sidebar a {
      display: block;
      padding: 14px 25px;
      text-decoration: none;
      color: white;
      transition: 0.3s;
      font-size: 16px;
    }

    .sidebar a:hover {
      background: #159c5c;
    }

    /* Main Content */
    .main {
      margin-left: 240px;
      width: calc(100% - 240px);
      padding: 30px;
      overflow-y: auto;
    }

    /* Marquee */
    .marquee {
      background: #1dbf73;
      color: white;
      padding: 15px;
      font-weight: bold;
      font-size: 18px;
      border-radius: 8px;
      margin-bottom: 30px;
      height: 50px;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
      position: relative;
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .marquee span {
      position: absolute;
      animation: scroll-left 12s linear infinite;
      white-space: nowrap;
    }

    @keyframes scroll-left {
      0% { left: 100%; }
      100% { left: -100%; }
    }

    /* Slideshow */
    .slideshow-container {
      position: relative;
      width: 100%;
      height: 400px;
      border-radius: 16px;
      overflow: hidden;
      box-shadow: 0 10px 25px rgba(0, 0, 0, 0.15);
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
  </style>
</head>
<body>

  <div class="sidebar">
    <h2>🛠 Admin Panel</h2>
    <a href="dashboard.php">🏠 Dashboard</a>
    <a href="admin_manage_data.php">🗃 Manage Data</a>
    <a href="message.php">💬 Messages</a>
    <!--<a href="view_payments.php">✅ view_payments</a>-->
    <a href="approve_withdrawals.php">✅ Approve Withdrawals</a>
    <a href="rate.php">⭐ View Ratings</a>
    <a href="../auth/logout.php">🚪 Logout</a>
  </div>

  <div class="main">
    <div class="marquee">
      <span>👋 WELCOME ADMIN — PLEASE MANAGE THE PLATFORM EFFECTIVELY AND PROFESSIONALLY!</span>
    </div>

    <div class="slideshow-container">
      <div class="slide">
        <img src="slide1.png" alt="Slide 1">
      </div>
      <div class="slide">
        <img src="slide2.png" alt="Slide 2">
      </div>
      <div class="slide">
        <img src="slide3.png" alt="Slide 3">
      </div>
    </div>
  </div>

  <script>
    let slideIndex = 0;
    const slides = document.getElementsByClassName("slide");

    function showSlides() {
      for (let i = 0; i < slides.length; i++) {
        slides[i].style.display = "none";
      }
      slideIndex++;
      if (slideIndex > slides.length) { slideIndex = 1; }
      slides[slideIndex - 1].style.display = "block";
      setTimeout(showSlides, 3000); // Change every 3 seconds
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
