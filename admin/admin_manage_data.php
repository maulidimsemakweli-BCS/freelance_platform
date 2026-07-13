<?php
session_start();
require '../includes/db_connect.php';

// Hakikisha ni admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../auth/login.php");
    exit;
}

$type = isset($_GET['type']) ? $_GET['type'] : 'users';
$message = '';

// Delete action
if (isset($_GET['delete']) && is_numeric($_GET['delete']) && isset($_GET['type'])) {
    $id = intval($_GET['delete']);
    $table = $_GET['type'];

    $allowed = ['users', 'gigs', 'orders'];
    if (in_array($table, $allowed)) {
        $stmt = $conn->prepare("DELETE FROM $table WHERE id = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $message = ucfirst($table) . " record deleted successfully.";
    }
}

// Fetch data based on type
switch ($type) {
    case 'users':
        $result = $conn->query("SELECT id, username, email, role FROM users ORDER BY id DESC");
        break;
    case 'gigs':
        $result = $conn->query("SELECT g.id, g.title, u.username AS freelancer FROM gigs g JOIN users u ON g.freelancer_id = u.id ORDER BY g.id DESC");
        break;
    case 'orders':
        $result = $conn->query("SELECT o.id, o.status, u.username AS client, g.title AS gig FROM orders o JOIN users u ON o.client_id = u.id JOIN gigs g ON o.gig_id = g.id ORDER BY o.id DESC");
        break;
    default:
        $result = false;
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Data Management</title>
    <style>
        body { font-family: Arial; background: #f4f4f4; }
        .container { max-width: 1000px; margin: 40px auto; background: white; padding: 30px; border-radius: 10px; }
        h2 { color: #1dbf73; text-align: center; }
        .nav { text-align: center; margin-bottom: 20px; }
        .nav a { margin: 0 10px; text-decoration: none; color: #1dbf73; font-weight: bold; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th, td { padding: 12px; border-bottom: 1px solid #ccc; text-align: left; }
        th { background-color: #1dbf73; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        .btn-del { color: red; font-weight: bold; text-decoration: none; }
        .msg { color: green; text-align: center; font-weight: bold; }
    </style>
</head>
<body>
<div class="container">
    <h2>🛠 Admin - Manage <?= ucfirst($type) ?></h2>
    <div class="nav">
        <a href="admin_manage_data.php?type=users">Users</a> |
        <a href="admin_manage_data.php?type=gigs">Gigs</a> |
        <a href="admin_manage_data.php?type=orders">Orders</a>
    </div>

    <?php if ($message): ?>
        <p class="msg"><?= htmlspecialchars($message) ?></p>
    <?php endif; ?>

    <?php if ($result && $result->num_rows > 0): ?>
        <table>
            <tr>
                <?php foreach ($result->fetch_fields() as $field): ?>
                    <th><?= ucfirst($field->name) ?></th>
                <?php endforeach; ?>
                <th>Action</th>
            </tr>
            <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <?php foreach ($row as $value): ?>
                        <td><?= htmlspecialchars($value) ?></td>
                    <?php endforeach; ?>
                    <td><a class="btn-del" href="?type=<?= $type ?>&delete=<?= $row['id'] ?>" onclick="return confirm('Delete this item?')">Delete</a></td>
                </tr>
            <?php endwhile; ?>
        </table>
    <?php else: ?>
        <p style="text-align:center; color:gray;">No data found.</p>
    <?php endif; ?>
    <p style="text-align:center; margin-top:20px;"><a href="dashboard.php">← Back to Dashboard</a></p>
</div>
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
