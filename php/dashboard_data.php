<?php
// php/dashboard_data.php
session_start();
header('Content-Type: application/json');
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    echo json_encode(['error' => 'not_logged_in']);
    exit();
}

$role = $_SESSION['role'] ?? 'admin';
include 'db.php';

// Total slots
$total = $conn->query("SELECT COUNT(*) as total FROM parking_slots")->fetch_assoc()['total'];
// Available slots
$available = $conn->query("SELECT COUNT(*) as available FROM parking_slots WHERE status='available'")->fetch_assoc()['available'];
// Occupied slots
$occupied = $conn->query("SELECT COUNT(*) as occupied FROM parking_slots WHERE status='occupied'")->fetch_assoc()['occupied'];
// Reserved slots
$reserved = $conn->query("SELECT COUNT(*) as reserved FROM parking_slots WHERE status='reserved'")->fetch_assoc()['reserved'];

// Daily usage (today)
$today = date('Y-m-d');
$daily_usage = $conn->query("SELECT COUNT(*) as daily FROM reservation WHERE DATE(reservation_date)='$today' AND status != 'cancelled'")->fetch_assoc()['daily'];

// Weekly usage (current week: Monday to Sunday)
$week_start = date('Y-m-d', strtotime('monday this week'));
$week_end = date('Y-m-d', strtotime('sunday this week'));
$weekly_usage = $conn->query("SELECT COUNT(*) as weekly FROM reservation WHERE DATE(reservation_date) BETWEEN '$week_start' AND '$week_end' AND status != 'cancelled'")->fetch_assoc()['weekly'];

// Monthly usage
$month = date('Y-m');
$monthly_usage = $conn->query("SELECT COUNT(*) as monthly FROM reservation WHERE DATE_FORMAT(reservation_date, '%Y-%m')='$month' AND status != 'cancelled'")->fetch_assoc()['monthly'];

// Cancelled reservations
$cancelled = $conn->query("SELECT COUNT(*) as cancelled FROM reservation WHERE status='cancelled'")->fetch_assoc()['cancelled'];


if ($role === 'staff') {
    // Staff can only see these stats
    $data = [
        'total' => $total,
        'available' => $available,
        'occupied' => $occupied,
        'reserved' => $reserved,
        'daily_usage' => $daily_usage,
        'cancelled' => $cancelled
    ];
} else {
    // Admin and others see all stats
    $data = [
        'total' => $total,
        'available' => $available,
        'occupied' => $occupied,
        'reserved' => $reserved,
        'daily_usage' => $daily_usage,
        'weekly_usage' => $weekly_usage,
        'monthly_usage' => $monthly_usage,
        'cancelled' => $cancelled
    ];
}
echo json_encode($data);
?>