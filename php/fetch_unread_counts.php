<?php
// fetch_unread_counts.php
require_once 'db.php';
header('Content-Type: application/json');

// Get unread message count for each user (for admin)
// Unread = messages from user to admin that are not yet marked as read
// We'll use a simple approach: add a column 'is_read' to chatbot_logs (if not yet present)
// For now, count all user messages with is_read = 0

$sql = "SELECT user_id, COUNT(*) as unread_count FROM chatbot_logs WHERE sender = 'user' AND (is_read IS NULL OR is_read = 0) GROUP BY user_id";
$result = $conn->query($sql);
$unread = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $unread[$row['user_id']] = (int)$row['unread_count'];
    }
}
echo json_encode(['unread' => $unread]);
