<?php
// validate_plate_entry.php
// This script checks if the detected plate matches any active reservation for a given slot

require_once 'db.php';
header('Content-Type: application/json');

// Read detected plate from file

$detected_plate = strtolower(str_replace(' ', '', trim(file_get_contents('../detected_plate.txt'))));
if (empty($detected_plate)) {
    echo json_encode(['success' => false, 'message' => 'No plate detected.']);
    exit;
}

// Get slot number and user_id from request (e.g., ?slot=A1&user_id=XXXX)
$slot_number = isset($_GET['slot']) ? $_GET['slot'] : '';
$user_id = isset($_GET['user_id']) ? $_GET['user_id'] : '';
if (empty($slot_number) || empty($user_id)) {
    echo json_encode(['success' => false, 'message' => 'No slot or user ID specified.']);
    exit;
}

// Find slot_id
$stmt = $conn->prepare('SELECT id FROM parking_slots WHERE slot_number = ? LIMIT 1');
$stmt->bind_param('s', $slot_number);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $slot_id = $row['id'];
} else {
    echo json_encode(['success' => false, 'message' => 'Slot not found.']);
    exit;
}

// Check for active reservation with matching plate number
$today = date('Y-m-d');
$now = date('H:i:s');

$res_sql = "SELECT r.id, r.user_id, r.plate_number, r.status FROM reservation r WHERE r.slot_id = ? AND r.user_id = ? AND LOWER(REPLACE(r.plate_number, ' ', '')) = ? AND r.status IN ('reserved','approved','occupied') LIMIT 1";
$res_stmt = $conn->prepare($res_sql);
$res_stmt->bind_param('iis', $slot_id, $user_id, $detected_plate);

// Debug output
error_log('DEBUG: slot_id=' . $slot_id . ', user_id=' . $user_id . ', date=' . $today . ', plate=' . $detected_plate . ', now=' . $now);
$res_stmt->execute();
$res_result = $res_stmt->get_result();
if ($res_row = $res_result->fetch_assoc()) {
    echo json_encode(['success' => true, 'message' => 'Plate matched with active reservation.', 'reservation' => $res_row]);
} else {
    echo json_encode(['success' => false, 'message' => 'No matching reservation for this plate and slot.']);
}
$conn->close();
