<?php
// 📌 Start session
session_start();

// 🛠️ Load PHPMailer classes
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// 🛠️ Load PHPMailer files
require '../PHPMailer/Exception.php';
require '../PHPMailer/PHPMailer.php';
require '../PHPMailer/SMTP.php';

// 🛠️ Load DB connection
require '../includes/db_connect.php';

// 📩 Status messages
$error = '';
$success = '';

// ✅ Handle form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role     = $_POST['role'];

    // ✅ Check kama email tayari imesajiliwa
    $check = $conn->prepare("SELECT id FROM users WHERE email = ?");
    $check->bind_param("s", $email);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $error = "⚠️ Email already registered!";
    } else {
        // ✅ Insert user
        $stmt = $conn->prepare("INSERT INTO users (username, email, password, role) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("ssss", $username, $email, $password, $role);

        if ($stmt->execute()) {
            // ✅ Send Email via PHPMailer
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host       = 'smtp.gmail.com';
                $mail->SMTPAuth   = true;
                $mail->Username   = 'maulidimsemakweli@gmail.com';   // ← Badilisha hii
                $mail->Password   = 'texc ygdb nupx rnpg';           // ← Badilisha App Password yako
                $mail->SMTPSecure = 'tls';
                $mail->Port       = 587;

                $mail->setFrom('maulidimsemakweli@gmail.com', 'Freelance Platform');
                $mail->addAddress($email, $username);

                $mail->isHTML(true);
                $mail->Subject = 'Welecome Freelance Platform!';
                $mail->Body    = "<h3>Habari $username,</h3>
                                  <p>Thank you for complete registration as <strong>$role</strong> in our Freelance Platform.</p>
                                  <p>we believe you will be happy with our services!</p>";

                $mail->send();
                $success = "✔️ registration successful and email sent to $email!";
            } catch (Exception $e) {
                $success = "✔️ registration successfu, But email not sent. Error: {$mail->ErrorInfo}";
            }
        } else {
            $error = "❌ Error on moving data: " . $stmt->error;
        }

        $stmt->close();
    }

    $check->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - Freelance Platform</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            background: linear-gradient(to right, #1dbf73, #0f8c4c);
            font-family: 'Segoe UI', sans-serif;
            color: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .register-box {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(12px);
            padding: 40px 50px;
            border-radius: 16px;
            width: 100%;
            max-width: 450px;
            box-shadow: 0 8px 20px rgba(0,0,0,0.2);
            text-align: center;
        }

        h2 {
            margin-bottom: 20px;
        }

        input, select {
            width: 100%;
            padding: 12px 14px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            font-size: 15px;
        }

        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: #fff;
            color: #1dbf73;
            font-weight: bold;
            font-size: 16px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button:hover {
            background: #1dbf73;
            color: white;
        }

        .message {
            font-weight: bold;
            margin-bottom: 10px;
        }

        .error { color: #ffdddd; }
        .success { color: #d2f8d2; }

        .extra {
            margin-top: 20px;
            font-size: 14px;
        }

        .extra a {
            color: #fff;
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="register-box">
        <h2>Create Your Account</h2>

        <?php if ($error): ?>
            <div class="message error"><?= $error ?></div>
        <?php endif; ?>
        <?php if ($success): ?>
            <div class="message success"><?= $success ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" placeholder="Full Name" required>
            <input type="email" name="email" placeholder="Email Address" required>
            <input type="password" name="password" placeholder="Create Password" required>

            <select name="role" required>
                <option value="">-- Register as --</option>
                <option value="freelancer">Freelancer</option>
                <option value="client">Client</option>
            </select>

            <button type="submit">Register</button>
        </form>

        <div class="extra">
            Already have an account? <a href="login.php">Login here</a>
        </div>
    </div>
    </script>
</body>
</html>
