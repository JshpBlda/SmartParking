<?php
// php/fetch_occupied_with_overtime.php
require_once 'db.php';
header('Content-Type: application/json');

date_default_timezone_set('Asia/Manila');
$now = new DateTime();

// Get latest reservation per slot with status 'occupied'
$res = $conn->query("SELECT ps.id, ps.slot_number, ps.status, ps.is_pwd_slot, r.user_id, r.start_time, r.end_time, r.reservation_date AS date, r.status AS reservation_status, r.id as reservation_id FROM parking_slots ps INNER JOIN reservation r ON ps.id = r.slot_id WHERE ps.status = 'occupied' AND r.status = 'occupied' AND r.id = (SELECT MAX(id) FROM reservation WHERE slot_id = ps.id AND status = 'occupied') ORDER BY ps.id ASC");
$slots = [];
while ($row = $res->fetch_assoc()) {
    // Compute overtime/extra charge
    $endDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $row['date'] . ' ' . $row['end_time']);
    if (!$endDateTime) {
        $endDateTime = DateTime::createFromFormat('Y-m-d H:i', $row['date'] . ' ' . $row['end_time']);
    }
    $extra_charge = 0;
    if ($endDateTime && $now > $endDateTime) {
        $interval = $now->getTimestamp() - $endDateTime->getTimestamp();
        $minutes = ceil($interval / 60);
        $overtime_blocks = ceil($minutes / 30);
        $extra_charge = $overtime_blocks * 10;
    }
    $slots[] = [
        'user_id' => $row['user_id'],
        'slot_number' => $row['slot_number'],
        'date' => $row['date'],
        'start_time' => $row['start_time'],
        'end_time' => $row['end_time'],
        'status' => $row['reservation_status'],
        'extra_charge' => $extra_charge
    ];
}
echo json_encode($slots);
