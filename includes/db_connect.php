<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "sasa";

$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// 🚀 Important: Set charset to utf8mb4
$conn->set_charset("utf8mb4");
?>
