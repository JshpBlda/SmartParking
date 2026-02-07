$fully_booked_all_hours = true;
$has_pending_reservation = false;

// Check for any pending reservation
$pending = $conn->query("SELECT COUNT(*) as cnt FROM reservation WHERE status = 'pending' AND DATE(reservation_date) = '$today'")->fetch_assoc()['cnt'];
if ($pending > 0) {
    $has_pending_reservation = true;
}

echo json_encode([
    'fully_booked_all_hours' => $fully_booked_all_hours,
    'has_pending_reservation' => $has_pending_reservation
]);
<?php
// php/fully_booked_hours.php
include 'db.php';
header('Content-Type: application/json');

$today = date('Y-m-d');
$start = strtotime($today . ' 00:00:00');
$end = strtotime($today . ' 23:59:59');

// Get all slots
$slots = [];
$res = $conn->query("SELECT slot_id FROM parking_slots");
while ($row = $res->fetch_assoc()) {
    $slots[] = $row['slot_id'];
}
$total_slots = count($slots);

$fully_booked_all_hours = true;

// Only check from 8am (8) to 10pm (21)
for ($hour = 8; $hour <= 21; $hour++) {
    $hour_start = date('Y-m-d H:00:00', strtotime("$today +$hour hour"));
    $hour_end = date('Y-m-d H:59:59', strtotime("$today +$hour hour"));
    // For this hour, count how many slots are booked (not cancelled)
    $q = "SELECT COUNT(DISTINCT slot_id) as booked FROM reservation WHERE status != 'cancelled' AND ((reservation_start <= '$hour_end' AND reservation_end >= '$hour_start'))";
    $r = $conn->query($q);
    $booked = $r->fetch_assoc()['booked'];
    if ($booked < $total_slots) {
        $fully_booked_all_hours = false;
        break;
    }
}

echo json_encode(['fully_booked_all_hours' => $fully_booked_all_hours]);
?>
