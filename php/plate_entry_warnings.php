<?php
require_once 'db.php';
header('Content-Type: application/json');

// Fetch unauthorized plate detections (no matching reservation)
$sql = "SELECT 
    e.id AS entry_id,
    e.slot AS detected_slot,
    e.plate_number AS detected_plate,
    e.detected_time,
    r.id AS reservation_id,
    r.user_id,
    r.plate_number AS reserved_plate,
    r.slot_id,
    r.status
FROM entry_logs e
LEFT JOIN reservation r
    ON e.slot = r.slot_id
    AND e.plate_number = r.plate_number
    AND r.status IN ('reserved', 'approved', 'occupied')
WHERE r.id IS NULL
ORDER BY e.detected_time DESC
LIMIT 50";

$result = $conn->query($sql);
$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $data[] = [
            'entry_id' => $row['entry_id'],
            'detected_slot' => $row['detected_slot'],
            'detected_plate' => $row['detected_plate'],
            'detected_time' => $row['detected_time'],
            'warning' => 'Unauthorized plate detected in slot ' . $row['detected_slot']
        ];
    }
}
$conn->close();
echo json_encode(['data' => $data]);
