<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

// Dapat may user_id sa session
if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in.']);
    exit;
}
$user_id = $_SESSION['user_id'];

// Kunin lahat ng active (reserved) tickets ng user
$sql = "SELECT r.id, r.slot_id, r.reservation_date, r.start_time, r.end_time, r.status, s.slot_number
    FROM reservation r
    JOIN parking_slots s ON r.slot_id = s.id
    WHERE r.user_id = ? AND r.status IN ('reserved','approved','occupied')
    ORDER BY r.reservation_date DESC, r.start_time DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$tickets = [];
while ($row = $result->fetch_assoc()) {
    $tickets[] = $row;
}
echo json_encode(['tickets' => $tickets]);
?>
