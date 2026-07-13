<?php // index.php ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Fiverr Clone</title>
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    body {
      font-family: 'Poppins', sans-serif;
      background-color: #f4f6f8;
    }

    /* Navbar */
    .navbar {
      background-color: #1dbf73;
      padding: 20px 40px;
      display: flex;
      justify-content: space-between;
      align-items: center;
      flex-wrap: wrap;
    }

    .logo {
      color: white;
      font-size: 22px;
      font-weight: 600;
    }

    .menu {
      display: flex;
      flex-wrap: wrap;
    }

    .menu a {
      color: white;
      text-decoration: none;
      margin-left: 25px;
      font-size: 16px;
      transition: color 0.3s ease;
    }

    .menu a:hover {
      color: #e2e6ea;
    }

    /* Hamburger Icon */
    .hamburger {
      display: none;
      font-size: 28px;
      color: white;
      cursor: pointer;
    }

    @media (max-width: 768px) {
      .menu {
        display: none;
        flex-direction: column;
        width: 100%;
        background-color: #1dbf73;
        margin-top: 10px;
      }

      .menu.show {
        display: flex;
      }

      .menu a {
        margin: 10px 20px;
      }

      .hamburger {
        display: block;
      }
    }

    /* Slideshow */
    .slideshow {
      position: relative;
      width: 100%;
      height: 600px;
      overflow: hidden;
    }

    .slideshow img {
      position: absolute;
      width: 100%;
      height: 600px;
      object-fit: cover;
      opacity: 0;
      transition: opacity 1s ease-in-out;
    }

    .slideshow img.active {
      opacity: 1;
    }

    /* Footer */
    .footer {
      text-align: center;
      padding: 20px;
      background-color: white;
      color: #777;
      font-size: 14px;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<div class="navbar">
  <div class="logo">🌟 freelance platform</div>
  <div class="hamburger" onclick="toggleMenu()">&#9776;</div>
  <div class="menu" id="navMenu">
    <a href="auth/login.php">Login as Client</a>
    <a href="auth/login.php">Login as Freelancer</a>
    <a href="auth/login.php">Login as Admin</a>
    <a href="auth/register.php">Register</a>
  </div>
</div>

<!-- Slideshow -->
<div class="slideshow">
  <img src="slide1.png" class="active" alt="Slide 1">
  <img src="slidee2.png" alt="Slide 2">
  <img src="slide3.png" alt="Slide 3">
</div>

<!-- Footer -->
<div class="footer">
  &copy; <?php echo date("Y"); ?> freelance platform. All Rights Reserved | Developed by maulidi msemakweli
</div>

<!-- Scripts -->
<script>
  // Slideshow script
  const slides = document.querySelectorAll('.slideshow img');
  let index = 0;

  setInterval(() => {
    slides[index].classList.remove('active');
    index = (index + 1) % slides.length;
    slides[index].classList.add('active');
  }, 4000);

  // Toggle menu
  function toggleMenu() {
    const menu = document.getElementById('navMenu');
    menu.classList.toggle('show');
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
