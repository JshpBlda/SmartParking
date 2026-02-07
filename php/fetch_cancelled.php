<?php
include 'db.php';
header('Content-Type: application/json');

// Join with parking_slots to get slot_number, and include reservation_date
$res = $conn->query("SELECT r.user_id, s.slot_number, r.start_time, r.end_time, r.reservation_date, r.status FROM reservation r LEFT JOIN parking_slots s ON r.slot_id = s.id WHERE r.status = 'cancelled' ORDER BY r.reservation_date DESC");
$cancelled = [];
while ($row = $res->fetch_assoc()) {
    $cancelled[] = [
        'user_id' => $row['user_id'],
        'slot_number' => $row['slot_number'],
        'start_time' => $row['start_time'],
        'end_time' => $row['end_time'],
        'date' => $row['reservation_date'],
        'status' => $row['status']
    ];
}
echo json_encode($cancelled);
?>
