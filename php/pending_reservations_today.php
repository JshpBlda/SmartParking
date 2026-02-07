<?php
// php/pending_reservations_today.php
include 'db.php';
header('Content-Type: application/json');
$today = date('Y-m-d');
$sql = "SELECT r.id, r.user_id, r.slot_id, r.start_time, r.end_time, s.slot_number FROM reservation r JOIN parking_slots s ON r.slot_id = s.id WHERE r.status = 'reserved' AND r.reservation_date = ? ORDER BY r.start_time ASC";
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
