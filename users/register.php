<?php
// 🛠️ Import PHPMailer classes juu kabisa
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 🛠️ PHPMailer files
require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';

// 🛠️ DB connection
require '../includes/db_connect.php';

// ✅ Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = $_POST['username'];
    $email = $_POST['email'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
$role = $_POST['role'];

    // Check kama email ipo tayari
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        echo "<p style='color:red;'>⚠️ Error: Email already registered!</p>";
    } else {
        // Insert user
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
$stmt->bind_param("ssss", $username, $email, $password, $role);


        if ($stmt->execute()) {
            // PHPMailer part
            $mail = new PHPMailer(true);

            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'maulidimsemakweli@gmail.com';
                $mail->Password   = 'texc ygdb nupx rnpg';
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('maulidimsemakweli@gmail.com', 'Fiverr Clone System');
                $mail->addAddress($email, $username);

                $mail->isHTML(true);
                $mail->Subject = 'Karibu Fiverr Clone!';
                $mail->Body    = "<h3>Ahsante $username kwa kujisajili kwenye Fiverr Clone System yetu.</h3>";

                $mail->send();
                echo "<p style='color:green;'>✔️ Usajili umefanikiwa na email imetumwa!</p>";
            } catch (Exception $e) {
                echo "<p style='color:orange;'>✔️ Usajili umefanikiwa ila email haijatuma. Error: {$mail->ErrorInfo}</p>";
            }

        } else {
            echo "<p style='color:red;'>Error: " . $stmt->error . "</p>";
        }

        $stmt->close();
    }
}
?>

<!-- ✅ Form ya Usajili -->
<h2>Register</h2>
<form method="POST">
    <label>Username:</label><br>
    <input type="text" name="username" required><br><br>

    <label>Email:</label><br>
    <input type="email" name="email" required><br><br>

    <label>Password:</label><br>
    <input type="password" name="password" required><br><br>
    <label>Register as:</label><br>
<select name="role" required>
    <option value="client">Client</option>
    <option value="freelancer">Freelancer</option>
</select><br><br>


    <button type="submit">Register</button>
</form>

<p>Need help? <a href="../chatbot.php">Ask our Chatbot</a></p>
<p><a href="../index.php">Back to Home</a></p>
