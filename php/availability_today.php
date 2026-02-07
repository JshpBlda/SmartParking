<?php
header("Content-Type: application/json");
include 'db.php';
$today = date('Y-m-d'); // Always use server's current date
$today = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$area = isset($_GET['area']) ? intval($_GET['area']) : 0;
$where = $area ? "WHERE area_id = $area" : "";
// Get all slots with their id
$sql = "SELECT id, slot_number FROM parking_slots $where";
$res = $conn->query($sql);
$slots = [];
while ($row = $res->fetch_assoc()) {
    $slots[$row['id']] = [
        'slot_number' => $row['slot_number'],
        'status' => 'Available'
    ];
}
// Get today's bookings (only for slots in this area)
if ($area) {
    $bookings = $conn->query("SELECT r.slot_id, r.status FROM reservation r JOIN parking_slots s ON r.slot_id = s.id WHERE r.reservation_date = '$today' AND r.status IN ('reserved','occupied') AND s.area_id = $area");
} else {
    $bookings = $conn->query("SELECT r.slot_id, r.status FROM reservation r JOIN parking_slots s ON r.slot_id = s.id WHERE r.reservation_date = '$today' AND r.status IN ('reserved','occupied')");
}
// Track the highest priority status for each slot
$slotStatusPriority = [];
while ($b = $bookings->fetch_assoc()) {
    $slot_id = $b['slot_id'];
    $status = strtolower($b['status']);
    if (!isset($slotStatusPriority[$slot_id])) {
        $slotStatusPriority[$slot_id] = $status;
    } else {
        // Occupied > Reserved
        if ($status === 'occupied' || $slotStatusPriority[$slot_id] === 'occupied') {
            $slotStatusPriority[$slot_id] = 'occupied';
        } else {
            $slotStatusPriority[$slot_id] = 'reserved';
        }
    }
}
foreach ($slotStatusPriority as $slot_id => $status) {
    $slots[$slot_id]['status'] = ucfirst($status);
}
// Output as array of slot objects
echo json_encode(array_values($slots));
?>
