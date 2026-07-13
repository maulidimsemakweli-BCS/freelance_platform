<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'freelancer') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

$freelancer_id = $_SESSION['user_id'];
$gig_id = $_GET['id'] ?? 0;

// Step 1: Hakikisha gig ni ya freelancer huyu
$stmt = $conn->prepare("SELECT image, video FROM gigs WHERE id = ? AND freelancer_id = ?");
$stmt->bind_param("ii", $gig_id, $freelancer_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<p style='color:red; text-align:center;'>⚠️ Gig not found or not yours.</p>";
    exit;
}

$gig = $result->fetch_assoc();

// Step 2: Pata order_ids zote zinazohusiana na gig hii
$order_ids_stmt = $conn->prepare("SELECT id FROM orders WHERE gig_id = ?");
$order_ids_stmt->bind_param("i", $gig_id);
$order_ids_stmt->execute();
$order_result = $order_ids_stmt->get_result();

$order_ids = [];
while ($row = $order_result->fetch_assoc()) {
    $order_ids[] = $row['id'];
}
$order_ids_stmt->close();

// Step 3: Futa payments zinazohusiana na hizo orders
if (!empty($order_ids)) {
    $in_clause = implode(',', array_fill(0, count($order_ids), '?'));
    $types = str_repeat('i', count($order_ids));

    $delete_payments = $conn->prepare("DELETE FROM payments WHERE order_id IN ($in_clause)");
    $delete_payments->bind_param($types, ...$order_ids);
    $delete_payments->execute();
    $delete_payments->close();

    // Step 4: Futa orders zinazohusiana na gig
    $delete_orders = $conn->prepare("DELETE FROM orders WHERE id IN ($in_clause)");
    $delete_orders->bind_param($types, ...$order_ids);
    $delete_orders->execute();
    $delete_orders->close();
}

// Step 5: Futa files (kama zipo)
if (!empty($gig['image']) && file_exists($gig['image'])) {
    unlink($gig['image']);
}

if (!empty($gig['video']) && file_exists($gig['video'])) {
    unlink($gig['video']);
}

// Step 6: Futa gig yenyewe
$stmt = $conn->prepare("DELETE FROM gigs WHERE id = ? AND freelancer_id = ?");
$stmt->bind_param("ii", $gig_id, $freelancer_id);

if ($stmt->execute()) {
    header("Location: my_gigs.php?deleted=1");
    exit;
} else {
    echo "<p style='color:red;'>❌ Error deleting gig: " . $stmt->error . "</p>";
}
?>
