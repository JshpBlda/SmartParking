<?php
// php/fetch_admin_slot_logs.php
include 'db.php';
header('Content-Type: application/json');
$today = date('Y-m-d');
$sql = "SELECT admin, action, details, log_time FROM admin_slot_logs WHERE DATE(log_time) = ? ORDER BY log_time DESC LIMIT 20";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $today);
$stmt->execute();
$res = $stmt->get_result();
$list = [];
while ($row = $res->fetch_assoc()) {
    $list[] = $row;
}
echo json_encode($list);
?>
