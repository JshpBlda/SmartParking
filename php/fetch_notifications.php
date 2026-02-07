<?php
require_once 'db.php';
header('Content-Type: application/json');

// Get user_id from GET or POST (for demo, GET is used)
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : null;

$response = ['success' => false, 'notifications' => []];

if ($user_id) {
    $stmt = $conn->prepare("SELECT id, message, is_read, created_at FROM notifications WHERE user_id = ? ORDER BY created_at DESC LIMIT 20");
    $stmt->bind_param('s', $user_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $notifications = [];
    while ($row = $result->fetch_assoc()) {
        $notifications[] = $row;
    }
    $stmt->close();
    $response['success'] = true;
    $response['notifications'] = $notifications;
}

$conn->close();
echo json_encode($response);
