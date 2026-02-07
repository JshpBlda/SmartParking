<?php

header("Content-Type: application/json");
include 'db.php';

// Accept ?date=YYYY-MM-DD, default to today
$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');

$vehicle_type = isset($_GET['vehicle_type']) ? $_GET['vehicle_type'] : '';
$where = '';
if ($vehicle_type) {
    $vehicle_type_esc = $conn->real_escape_string($vehicle_type);
    $where = "WHERE vehicle_type = '" . $vehicle_type_esc . "'";
}
$sql = "SELECT id, slot_number, near_entrance, covered, near_exit, is_pwd_slot, vehicle_type FROM parking_slots $where";
$result = $conn->query($sql);
$slots = [];
if ($result === false) {
    http_response_code(500);
    echo json_encode(["error" => "Query failed: " . $conn->error]);
    exit;
}
while ($row = $result->fetch_assoc()) {
    $slot_id = $row['id'];
    $status = 'Available';
    // Hanapin lahat ng reservation na hindi exited/cancelled/completed para sa selected date
    $rStmt = $conn->prepare("SELECT status FROM reservation WHERE slot_id = ? AND reservation_date = ? AND status IN ('reserved','occupied')");
    $rStmt->bind_param("is", $slot_id, $date);
    $rStmt->execute();
    $rStmt->bind_result($res_status);
    $found_reserved = false;
    $found_occupied = false;
    while ($rStmt->fetch()) {
        if ($res_status === 'occupied') $found_occupied = true;
        if ($res_status === 'reserved') $found_reserved = true;
    }
    $rStmt->close();
    if ($found_occupied) $status = 'Occupied';
    else if ($found_reserved) $status = 'Reserved';
    else $status = 'Available';
    $row['status'] = $status;
    $row['near_entrance'] = isset($row['near_entrance']) ? (int)$row['near_entrance'] : 0;
    $row['covered'] = isset($row['covered']) ? (int)$row['covered'] : 0;
    $row['near_exit'] = isset($row['near_exit']) ? (int)$row['near_exit'] : 0;
    $row['is_pwd_slot'] = isset($row['is_pwd_slot']) ? (int)$row['is_pwd_slot'] : 0;
    $slots[] = $row;
}
// Natural/alphanumeric sort for slot_number
usort($slots, function($a, $b) {
    // Use strnatcasecmp for case-insensitive natural order
    return strnatcasecmp($a['slot_number'], $b['slot_number']);
});
echo json_encode($slots);
?>