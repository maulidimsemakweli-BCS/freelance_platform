<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'client') {
    header("Location: ../auth/login.php");
    exit;
}

require '../includes/db_connect.php';

$request_id = $_GET['id'] ?? 0;
$client_id = $_SESSION['user_id'];

// Hakikisha request ni ya client huyu
$check = $conn->prepare("SELECT attachment FROM requests WHERE id = ? AND client_id = ?");
$check->bind_param("ii", $request_id, $client_id);
$check->execute();
$result = $check->get_result();

if ($result->num_rows === 0) {
    die("⚠️ Request not found or you don't have permission.");
}

$request = $result->fetch_assoc();

// Futa attachment kama ipo
if (!empty($request['attachment']) && file_exists($request['attachment'])) {
    unlink($request['attachment']);
}

// Futa request
$delete = $conn->prepare("DELETE FROM requests WHERE id = ? AND client_id = ?");
$delete->bind_param("ii", $request_id, $client_id);

if ($delete->execute()) {
    header("Location: view_requests.php?deleted=1");
    exit;
} else {
    die("❌ Error deleting request: " . $delete->error);
}
