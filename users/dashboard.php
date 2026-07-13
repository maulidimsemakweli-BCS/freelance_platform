<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
?>

<h1>Karibu <?php echo $_SESSION['username']; ?> kwenye Dashboard yako!</h1>
<p>Hapa unaweza kuongeza huduma zako, kuangalia orders nk.</p>
<a href="logout.php">Logout</a>
