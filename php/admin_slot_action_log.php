<?php
// php/admin_slot_action_log.php
// Log admin actions for slot management
include 'db.php';

if (!isset($_POST['admin'], $_POST['action'], $_POST['details'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => 'Missing parameters']);
    exit;
}
$admin = $_POST['admin'];
$action = $_POST['action']; // add, remove, edit
$details = $_POST['details'];
$now = date('Y-m-d H:i:s');

$stmt = $conn->prepare("INSERT INTO admin_slot_logs (admin, action, details, log_time) VALUES (?, ?, ?, ?)");
$stmt->bind_param('ssss', $admin, $action, $details, $now);
$stmt->execute();
echo json_encode(['success' => true]);
?>
