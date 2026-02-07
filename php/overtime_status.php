<?php
// php/overtime_status.php
session_start();
include 'db.php';
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Asia/Manila');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in.']);
    exit;
}
$user_id = $_SESSION['user_id'];
$now = new DateTime();

// Hanapin ang active reservation na lumagpas na sa end_time
$sql = "SELECT id, end_time, reservation_date FROM reservation WHERE user_id = ? AND status IN ('reserved','approved','occupied') ORDER BY reservation_date DESC, end_time DESC LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $user_id);
$stmt->execute();
$res = $stmt->get_result();
if ($row = $res->fetch_assoc()) {
    $endDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $row['reservation_date'] . ' ' . $row['end_time']);
    if (!$endDateTime) {
        $endDateTime = DateTime::createFromFormat('Y-m-d H:i', $row['reservation_date'] . ' ' . $row['end_time']);
    }
    if ($endDateTime && $now > $endDateTime) {
        $interval = $now->getTimestamp() - $endDateTime->getTimestamp();
        $minutes = ceil($interval / 60);
        $overtime_blocks = ceil($minutes / 30);
        $charge = $overtime_blocks * 10;
        echo json_encode([
            'overtime' => true,
            'minutes' => $minutes,
            'charge' => $charge,
            'reservation_id' => $row['id'],
            'end_time' => $row['end_time'],
            'reservation_date' => $row['reservation_date'],
            'debug_now' => $now->format('Y-m-d H:i:s'),
            'debug_end' => $endDateTime ? $endDateTime->format('Y-m-d H:i:s') : null
        ]);
        exit;
    }
}
echo json_encode(['overtime' => false, 'debug_now' => $now->format('Y-m-d H:i:s'), 'debug_row' => isset($row) ? $row : null]);
?>
