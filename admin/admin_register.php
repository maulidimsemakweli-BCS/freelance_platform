<?php
session_start();
require '../includes/db_connect.php';

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);

    // Check kama email tayari ipo
    $stmt = $conn->prepare("SELECT id FROM admin WHERE email = ?");
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $stmt->store_result();

    if ($stmt->num_rows > 0) {
        echo "<p style='color:red;'>⚠️ Email tayari imesajiliwa kama admin!</p>";
    } else {
        // Insert admin mpya
        $stmt = $conn->prepare("INSERT INTO admin (username, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $username, $email, $password);

        if ($stmt->execute()) {
            echo "<p style='color:green;'>✔️ Usajili wa admin umefanikiwa! Tafadhali login sasa.</p>";
        } else {
            echo "<p style='color:red;'>⚠️ Error: " . $stmt->error . "</p>";
        }
    }

    $stmt->close();
}
?>

<!-- Admin Registration Form -->
<h2>Admin Register</h2>
<form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>

    <button type="submit">Register as Admin</button>
</form>

<p><a href="admin_login.php">Go to Admin Login</a></p>
<p><a href="../index.php">Back to Home</a></p>
