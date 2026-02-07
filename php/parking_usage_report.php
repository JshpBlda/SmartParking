<?php
// php/parking_usage_report.php
include 'db.php';
header('Content-Type: application/json');

// Get all completed, exited, or occupied reservations (exclude cancelled)
$res = $conn->query("SELECT start_time, end_time, reservation_date, slot_id FROM reservation WHERE status IN ('completed','exited','occupied','reserved') AND start_time IS NOT NULL AND end_time IS NOT NULL");


$total_hours = 0;
$total_bookings = 0;
$total_stay = 0;
$slot_days = [];
$slot_ids = [];
$usage_today = 0;
$today = date('Y-m-d');

while ($row = $res->fetch_assoc()) {
    $start = strtotime($row['reservation_date'] . ' ' . $row['start_time']);
    $end = strtotime($row['reservation_date'] . ' ' . $row['end_time']);
    if ($end > $start) {
        $hours = ($end - $start) / 3600;
        $total_hours += $hours;
        $total_stay += $hours;
        $total_bookings++;
        $slot_ids[$row['slot_id']] = true;
        $day = $row['reservation_date'];
        if (!isset($slot_days[$row['slot_id']])) $slot_days[$row['slot_id']] = [];
        $slot_days[$row['slot_id']][$day] = true;
        if ($row['reservation_date'] === $today) {
            $usage_today += $hours;
        }
    }
}

// Slot Utilization: (total slot-days used / (total slots * days in system)) * 100
$total_slots = $conn->query("SELECT COUNT(*) as total FROM parking_slots")->fetch_assoc()['total'];
$first_res = $conn->query("SELECT MIN(reservation_date) as first FROM reservation WHERE reservation_date IS NOT NULL")->fetch_assoc()['first'];
$last_res = $conn->query("SELECT MAX(reservation_date) as last FROM reservation WHERE reservation_date IS NOT NULL")->fetch_assoc()['last'];
$days = 1;
if ($first_res && $last_res) {
    $days = max(1, (strtotime($last_res) - strtotime($first_res)) / 86400 + 1);
}
$slot_days_used = 0;
foreach ($slot_days as $days_used) {
    $slot_days_used += count($days_used);
}
$utilization = $total_slots > 0 && $days > 0 ? round(($slot_days_used / ($total_slots * $days)) * 100, 2) : 0;
$avg_stay = $total_bookings > 0 ? round($total_stay / $total_bookings, 2) : 0;

echo json_encode([
    'usage_today' => round($usage_today, 2),
    'total_hours' => round($total_hours, 2),
    'total_bookings' => $total_bookings,
    'utilization' => $utilization,
    'avg_stay' => $avg_stay
]);
?>
