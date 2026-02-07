<?php
include 'db.php';
header('Content-Type: application/json');

$status = isset($_GET['status']) ? $_GET['status'] : '';
$area = isset($_GET['area']) ? intval($_GET['area']) : 0;
$vehicle_type = isset($_GET['vehicle_type']) ? $_GET['vehicle_type'] : '';
$where = [];
if ($area) $where[] = "area_id = $area";
if ($status) $where[] = "status = '$status'";
if ($vehicle_type) $where[] = "vehicle_type = '" . $conn->real_escape_string($vehicle_type) . "'";
$where_sql = count($where) ? ("WHERE " . implode(' AND ', $where)) : "";

if ($status === 'reserved' || $status === 'occupied') {
    $query = "SELECT ps.id, ps.slot_number, ps.status, ps.is_pwd_slot, r.user_id, r.start_time, r.end_time, r.reservation_date FROM parking_slots ps INNER JOIN reservation r ON ps.id = r.slot_id $where_sql AND ps.status = '$status' AND r.status = '$status' AND r.id = (SELECT MAX(id) FROM reservation WHERE slot_id = ps.id AND status = '$status') ORDER BY ps.id ASC";
    $res = $conn->query($query);
    if (!$res) {
        die(json_encode(['error' => 'Query failed: ' . $conn->error, 'sql' => $query]));
    }
    $slots = [];
    while ($row = $res->fetch_assoc()) {
        $slots[] = [
            'id' => $row['id'],
            'slot_number' => $row['slot_number'],
            'status' => $row['status'],
            'is_pwd_slot' => isset($row['is_pwd_slot']) ? (int)$row['is_pwd_slot'] : 0,
            'user_id' => $row['user_id'],
            'start_time' => $row['start_time'],
            'end_time' => $row['end_time'],
            'reservation_date' => $row['reservation_date']
        ];
    }
    echo json_encode($slots);
} else {
    $query = "SELECT id, slot_number, status, is_pwd_slot, vehicle_type FROM parking_slots $where_sql ORDER BY id ASC";
    $res = $conn->query($query);
    if (!$res) {
        die(json_encode(['error' => 'Query failed: ' . $conn->error, 'sql' => $query]));
    }
    $slots = [];
    while ($row = $res->fetch_assoc()) {
        $slots[] = [
            'id' => $row['id'],
            'slot_number' => $row['slot_number'],
            'status' => $row['status'],
            'is_pwd_slot' => isset($row['is_pwd_slot']) ? (int)$row['is_pwd_slot'] : 0,
            'vehicle_type' => isset($row['vehicle_type']) ? $row['vehicle_type'] : null
        ];
    }
    echo json_encode($slots);
}
?>