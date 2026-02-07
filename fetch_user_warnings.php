<?php
// fetch_user_warnings.php
require_once 'php/db.php';
header('Content-Type: application/json');

$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : '';
if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'No user_id provided.']);
    exit;
}

$stmt = $conn->prepare('SELECT id, plate_number, expected_slot, actual_slot, message, created_at FROM user_warnings WHERE user_id = ? ORDER BY created_at DESC LIMIT 5');
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$warnings = [];
while ($row = $result->fetch_assoc()) {
    $warnings[] = $row;
}
$stmt->close();
$conn->close();
echo json_encode(['success' => true, 'warnings' => $warnings]);
