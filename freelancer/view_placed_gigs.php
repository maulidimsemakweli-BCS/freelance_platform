<?php
session_start();
include('../includes/db_connect.php');

// Hakikisha ni Freelancer Pekee
if (!isset($_SESSION['user_id']) || $_SESSION['role'] != 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

$freelancer_id = $_SESSION['user_id'];

// Approve or cancel order
if (isset($_GET['action']) && isset($_GET['id'])) {
    $order_id = intval($_GET['id']);
    $action = $_GET['action'];

    if ($action === 'approve') {
        $stmt = $conn->prepare("UPDATE orders SET status = 'approved' WHERE id = ? AND gig_id IN (SELECT id FROM gigs WHERE freelancer_id = ?)");
  //  } elseif ($action === 'cancel') {
       // $stmt = $conn->prepare("UPDATE orders SET status = 'cancelled' WHERE id = ? AND gig_id IN (SELECT id FROM gigs WHERE freelancer_id = ?)");
    }

    if (isset($stmt)) {
    $stmt->bind_param("ii", $order_id, $freelancer_id);
    $stmt->execute();
    header("Location: view_placed_gigs.php");
    exit;
}

}
?>
<!DOCTYPE html>
<html>
<head>
    <title>View placed Gigs</title>
    <meta charset="UTF-8">
    <style>
        body { font-family: Arial, sans-serif; background-color: #f4f4f4; margin: 0; padding: 0; }
        .container { max-width: 1000px; margin: 40px auto; background: #fff; padding: 30px; border-radius: 10px; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { text-align: center; color: #1dbf73; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { padding: 14px; border-bottom: 1px solid #ddd; text-align: left; }
        th { background-color: #1dbf73; color: white; }
        tr:nth-child(even) { background-color: #f9f9f9; }
        a.action-link { color: #1dbf73; text-decoration: none; margin-right: 10px; font-weight: bold; }
        a.action-link:hover { text-decoration: underline; }
        .navbar { background-color: #1dbf73; color: white; padding: 15px; text-align: center; }
        .navbar a { color: white; text-decoration: none; margin: 0 15px; }
    </style>
</head>
<body>
<div class="navbar">
    <a href="dashboard.php">Dashboard</a>
    <a href="dashboard.php">Logout</a>
</div>
<div class="container">
    <h2>📦 My Gigs from Clients</h2>
    <table>
        <tr>
            <th>Gigs ID</th>
            <th>Client</th>
            <th>Gig</th>
            <th>Status</th>
            <th>Date</th>
            <th>Actions</th>
        </tr>
        <?php
        $sql = "SELECT o.id, o.created_at, o.status, u.username AS client_name, g.title AS gig_title
                FROM orders o
                JOIN gigs g ON o.gig_id = g.id
                JOIN users u ON o.client_id = u.id
                WHERE g.freelancer_id = ?
                ORDER BY o.created_at DESC";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $freelancer_id);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            while ($row = $result->fetch_assoc()) {
                echo "<tr>";
                echo "<td>" . $row['id'] . "</td>";
                echo "<td>" . htmlspecialchars($row['client_name']) . "</td>";
                echo "<td>" . htmlspecialchars($row['gig_title']) . "</td>";
                $status = $row['status'] ?: 'Approved'; // default fallback
$color = ($status === 'approved') ? 'green' : (($status === 'cancelled') ? 'red' : '#000');
echo "<td><strong style='color: $color;'>" . ucfirst($status) . "</strong></td>";

                echo "<td>" . date('d M Y H:i', strtotime($row['created_at'])) . "</td>";
                echo "<td>";
                if ($row['status'] == 'pending') {
                    echo "<a class='action-link' href='view_placed_gigs.php?action=approve&id=" . $row['id'] . "'>Approve</a>";
                    echo "<a class='action-link' href='view_placed_gigs.php?action=cancel&id=" . $row['id'] . "'>Cancel</a>";
                } else {
                    echo "Approved";
                }
                echo "</td>";
                echo "</tr>";
            }
        } else {
            echo "<tr><td colspan='6' style='text-align:center; color:gray;'>No orders found.</td></tr>";
        }
        ?>
    </table>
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
