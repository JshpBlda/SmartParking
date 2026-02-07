<?php
// Endpoint para gawing 'occupied' ang slot kapag na-scan ang QR code
include 'db.php';
header('Content-Type: application/json');

// Pwedeng via GET or POST, dito GET para madali i-test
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

if ($slot['status'] === 'occupied') {
    echo json_encode(['message' => 'Slot already occupied.']);
    exit;
}
// 1. Update slot status
$update_sql = "UPDATE parking_slots SET status='occupied' WHERE id = ?";
$update_stmt = $conn->prepare($update_sql);
$update_stmt->bind_param('i', $slot_id);
$ok1 = $update_stmt->execute();
// 2. Update reservation status for today (if any)
$today = date('Y-m-d');
$res_sql = "UPDATE reservation SET status='occupied' WHERE slot_id = ? AND reservation_date = ? AND status = 'reserved'";
$res_stmt = $conn->prepare($res_sql);
$res_stmt->bind_param('is', $slot_id, $today);
$ok2 = $res_stmt->execute();
if ($ok1) {
    echo json_encode(['success' => 'Slot status updated to occupied.']);
} else {
    echo json_encode(['error' => 'Failed to update slot status.']);
}
?>
