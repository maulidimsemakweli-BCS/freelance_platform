<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

$client_id = $_SESSION['user_id'];
$gig_id = $_POST['gig_id'] ?? 0;

// Hakikisha gig ipo
$check = $conn->prepare("SELECT id FROM gigs WHERE id = ?");
$check->bind_param("i", $gig_id);
$check->execute();
$check->store_result();

if ($check->num_rows === 0) {
    die("⚠️ Gig not found.");
}

// Save new order
$stmt = $conn->prepare("INSERT INTO orders (gig_id, client_id, status) VALUES (?, ?, 'pending')");
$stmt->bind_param("ii", $gig_id, $client_id);

if ($stmt->execute()) {
    echo "<script>alert('✅ placed Gig successfully!'); window.location.href='my_placed_Gigs.php';</script>";
} else {
    echo "❌ Error placing order: " . $stmt->error;
}
