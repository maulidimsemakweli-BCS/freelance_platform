<?php
session_start();
session_unset();      // Ondoa data zote kutoka $_SESSION
session_destroy();    // Haribu session kabisa

// Rudi kwenye index au login page
header("Location: ../index.php");
exit;
