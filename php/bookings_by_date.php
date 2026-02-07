<?php
header('Content-Type: application/json');
include 'db.php';
$timezone = 'Asia/Manila';
date_default_timezone_set($timezone);

$date = isset($_GET['date']) ? $_GET['date'] : '';

// Accept date only (YYYY-MM-DD) or with time (YYYY-MM-DD HH:MM)
if (!$date) {
    echo json_encode([]);
    exit;
}

if (strpos($date, 'T') !== false) {
    $date = str_replace('T', ' ', $date);
}

// If time is provided, filter by exact datetime, else by date only

if (strlen($date) > 10) {
    $sql = "SELECT r.id as reservation_id, r.user_id, r.slot_id, r.reservation_date, r.start_time, r.end_time, r.status,
                   u.fname, u.lname, s.slot_number, s.area_id, a.name as location
            FROM reservation r
            LEFT JOIN registration u ON r.user_id = u.user_id
            LEFT JOIN parking_slots s ON r.slot_id = s.id
            LEFT JOIN parking_areas a ON s.area_id = a.id
            WHERE r.reservation_date = ? AND (r.status NOT IN ('exited', 'cancelled', 'completed') OR r.status = 'approved')
            ORDER BY r.reservation_date ASC";
} else {
    $sql = "SELECT r.id as reservation_id, r.user_id, r.slot_id, r.reservation_date, r.start_time, r.end_time, r.status,
                   u.fname, u.lname, s.slot_number, s.area_id, a.name as location
            FROM reservation r
            LEFT JOIN registration u ON r.user_id = u.user_id
            LEFT JOIN parking_slots s ON r.slot_id = s.id
            LEFT JOIN parking_areas a ON s.area_id = a.id
            WHERE DATE(r.reservation_date) = ? AND (r.status NOT IN ('exited', 'cancelled', 'completed') OR r.status = 'approved')
            ORDER BY r.reservation_date ASC";
}

$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $date);
$stmt->execute();
$result = $stmt->get_result();
$bookings = [];
while ($row = $result->fetch_assoc()) {
    $row['user_name'] = trim(($row['fname'] ?? '') . ' ' . ($row['lname'] ?? ''));
    $bookings[] = $row;
}
echo json_encode($bookings);
?>
