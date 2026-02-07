<?php
// save_admin_reply.php
require_once 'db.php';
header('Content-Type: application/json');

$user_id = isset($_POST['user_id']) ? $conn->real_escape_string($_POST['user_id']) : '';
$message = isset($_POST['message']) ? $conn->real_escape_string($_POST['message']) : '';
if (!$user_id || !$message) {
    echo json_encode(['success' => false, 'error' => 'Missing user_id or message']);
    exit;
}

// Insert admin reply into chatbot_logs
$sql = "INSERT INTO chatbot_logs (user_id, sender, message, created_at) VALUES ('$user_id', 'admin', '$message', NOW())";
if ($conn->query($sql)) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => $conn->error]);
}
