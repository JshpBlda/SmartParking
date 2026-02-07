<?php
// DEBUG: Show all errors for troubleshooting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: text/plain');

// Test fetch_admin_slot_logs.php logic
include 'db.php';
$today = date('Y-m-d');
$sql = "SELECT admin, action, details, log_time FROM admin_slot_logs WHERE DATE(log_time) = ? ORDER BY log_time DESC LIMIT 20";
$stmt = $conn->prepare($sql);
if (!$stmt) {
    echo "Prepare failed: " . $conn->error . "\n";
    exit;
}
$stmt->bind_param('s', $today);
if (!$stmt->execute()) {
    echo "Execute failed: " . $stmt->error . "\n";
    exit;
}
$res = $stmt->get_result();
$list = [];
while ($row = $res->fetch_assoc()) {
    $list[] = $row;
}
echo "Result: ";
print_r($list);
?>
