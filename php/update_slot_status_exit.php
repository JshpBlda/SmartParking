<?php
// Endpoint para gawing 'available' ang slot kapag na-scan ang QR code for exit
include 'db.php';
header('Content-Type: application/json');

$slot_number = isset($_GET['slot_number']) ? trim($_GET['slot_number']) : '';

if (!$slot_number) {
    echo json_encode(['error' => 'Missing slot_number.']);
    exit;
}

// Hanapin ang slot id base sa slot_number (case-insensitive)
$sql = "SELECT id, status FROM parking_slots WHERE LOWER(TRIM(slot_number)) = LOWER(TRIM(?))";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $slot_number);
$stmt->execute();
$result = $stmt->get_result();
if ($result->num_rows === 0) {
    echo json_encode(['error' => 'Parking slot not found.']);
    exit;
}
$slot = $result->fetch_assoc();
$slot_id = $slot['id'];

if ($slot['status'] === 'available') {
    echo json_encode(['message' => 'Slot already available.']);
    exit;
}
// 1. Update slot status
$update_sql = "UPDATE parking_slots SET status='available' WHERE id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param('i', $slot_id);
$ok1 = $update_stmt->execute();
// 2. Update reservation status for today (if any)
$today = date('Y-m-d');
// Mark as exited and completed for all active reservations for this slot today
$res_sql = "UPDATE reservation SET status='exited' WHERE slot_id = ? AND reservation_date = ? AND status = 'occupied'";
$res_stmt = $conn->prepare($res_sql);
$res_stmt->bind_param('is', $slot_id, $today);
$ok2 = $res_stmt->execute();

// Optionally, mark as completed as well if you want to track both
$res_sql2 = "UPDATE reservation SET status='completed' WHERE slot_id = ? AND reservation_date = ? AND status = 'exited'";
$res_stmt2 = $conn->prepare($res_sql2);
$res_stmt2->bind_param('is', $slot_id, $today);
$ok3 = $res_stmt2->execute();
if ($ok1) {
    echo json_encode(['success' => 'Slot status updated to available.']);
} else {
    echo json_encode(['error' => 'Failed to update slot status.']);
}
?>
