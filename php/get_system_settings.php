<?php
// php/get_system_settings.php
require_once 'db.php';
header('Content-Type: application/json');

$result = $conn->query('SELECT * FROM system_settings WHERE id = 1 LIMIT 1');
if ($row = $result->fetch_assoc()) {
    echo json_encode($row);
} else {
    echo json_encode([
        'parking_rate' => 0,
        'operating_start' => '08:00:00',
        'operating_end' => '17:00:00'
    ]);
}
$conn->close();
