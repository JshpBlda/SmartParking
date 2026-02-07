<?php
// php/get_operating_hours.php
require_once 'db.php';
header('Content-Type: application/json');


$date = isset($_GET['date']) ? $_GET['date'] : date('Y-m-d');
$stmt = $conn->prepare('SELECT operating_start, operating_end FROM system_settings WHERE operating_date = ? LIMIT 1');
$stmt->bind_param('s', $date);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode([
        'operating_start' => '08:00:00',
        'operating_end' => '17:00:00'
    ]);
}
$stmt->close();
$conn->close();
