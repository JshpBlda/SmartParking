<?php
// export_reservations.php
// Export reservation data to CSV for AI training
include 'db.php';
header('Content-Type: text/csv');
header('Content-Disposition: attachment; filename="reservations.csv"');

$out = fopen('php://output', 'w');
// CSV header
fputcsv($out, ['slot_id', 'reservation_date', 'start_time', 'status']);

$sql = "SELECT slot_id, reservation_date, start_time, status FROM reservation ORDER BY slot_id, reservation_date, start_time";
$result = $conn->query($sql);
if ($result) {
    while ($row = $result->fetch_assoc()) {
        fputcsv($out, [$row['slot_id'], $row['reservation_date'], $row['start_time'], $row['status']]);
    }
}
fclose($out);
$conn->close();
?>
