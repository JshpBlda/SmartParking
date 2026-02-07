<?php
// fetch_chat_history.php
require_once 'db.php';
header('Content-Type: application/json');

$user_id = isset($_GET['user_id']) ? $conn->real_escape_string($_GET['user_id']) : '';
if (!$user_id) {
    echo json_encode(['messages' => []]);
    exit;
}

// Mark all unread user messages as read for this user
$conn->query("UPDATE chatbot_logs SET is_read=1 WHERE user_id='$user_id' AND sender='user' AND is_read=0");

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
