<?php
// fetch_chat_users.php
require_once 'db.php';
header('Content-Type: application/json');

// Get unique user_id and name from chatbot_logs (assuming name is not in logs, join to users table if needed)
$sql = "SELECT DISTINCT user_id FROM chatbot_logs WHERE user_id IS NOT NULL ORDER BY user_id";
$result = $conn->query($sql);
$users = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // If you have a users table, fetch name here. For now, just use user_id as name.
        $users[] = [
            'user_id' => $row['user_id'],
            'name' => $row['user_id'] // Replace with actual name if available
        ];
    }
}
echo json_encode(['users' => $users]);
