<?php
// fetch_user_chat.php
require_once 'db.php';
session_start();
header('Content-Type: application/json');

// Get user_id from session (or GET/POST if needed)
$user_id = isset($_SESSION['user_id']) ? $conn->real_escape_string($_SESSION['user_id']) : '';
if (!$user_id) {
    echo json_encode(['messages' => []]);
    exit;
}

$sql = "SELECT sender, message, created_at FROM chatbot_logs WHERE user_id = '$user_id' AND message IS NOT NULL ORDER BY created_at ASC, id ASC";
$result = $conn->query($sql);
$messages = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'sender' => $row['sender'],
            'message' => $row['message'],
            'created_at' => $row['created_at']
        ];
    }
}
echo json_encode(['messages' => $messages]);
