<?php
// chat_ai_status.php
require_once 'db.php';
header('Content-Type: application/json');

// Set or get AI status for a user
$action = isset($_POST['action']) ? $_POST['action'] : '';
$user_id = isset($_POST['user_id']) ? $conn->real_escape_string($_POST['user_id']) : '';

if (!$user_id) {
    echo json_encode(['success' => false, 'error' => 'Missing user_id']);
    exit;
}

// Table: chat_ai_status (user_id, is_ai_active)
if ($action === 'set') {
    $is_ai_active = isset($_POST['is_ai_active']) ? intval($_POST['is_ai_active']) : 1;
    $sql = "INSERT INTO chat_ai_status (user_id, is_ai_active, updated_at) VALUES ('$user_id', $is_ai_active, NOW()) ON DUPLICATE KEY UPDATE is_ai_active = $is_ai_active, updated_at = NOW()";
    if ($conn->query($sql)) {
        echo json_encode(['success' => true]);
    } else {
        echo json_encode(['success' => false, 'error' => $conn->error]);
    }
} else {
    $sql = "SELECT is_ai_active FROM chat_ai_status WHERE user_id = '$user_id'";
    $result = $conn->query($sql);
    $is_ai_active = 1;
    if ($result && $row = $result->fetch_assoc()) {
        $is_ai_active = intval($row['is_ai_active']);
    }
    echo json_encode(['is_ai_active' => $is_ai_active]);
}
