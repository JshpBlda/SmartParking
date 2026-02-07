
<?php
require_once 'db.php';
header('Content-Type: application/json');

// Get latest reservation per slot with status 'occupied'
$res = $conn->query("SELECT ps.id, ps.slot_number, ps.status, ps.is_pwd_slot, r.user_id, r.start_time, r.end_time, r.reservation_date AS date, r.status AS reservation_status FROM parking_slots ps INNER JOIN reservation r ON ps.id = r.slot_id WHERE ps.status = 'occupied' AND r.status = 'occupied' AND r.id = (SELECT MAX(id) FROM reservation WHERE slot_id = ps.id AND status = 'occupied') ORDER BY ps.id ASC");
$slots = [];
while ($row = $res->fetch_assoc()) {
    $slots[] = [
        'user_id' => $row['user_id'],
        'slot_number' => $row['slot_number'],
        'date' => $row['date'],
        'start_time' => $row['start_time'],
        'end_time' => $row['end_time'],
        'status' => $row['reservation_status']
    ];
}
echo json_encode($slots);
