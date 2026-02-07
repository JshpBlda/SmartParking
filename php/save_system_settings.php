<?php
// DEBUG: Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// php/save_system_settings.php
session_start();
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_SESSION['admin_logged_in']) || !$_SESSION['admin_logged_in']) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit();
}
// Only admin can update operating hours
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode(['success' => false, 'message' => 'Only admin can update operating hours.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit();
}

$start = isset($_POST['operating_start']) ? $_POST['operating_start'] : '';
$end = isset($_POST['operating_end']) ? $_POST['operating_end'] : '';

// Get date for which to set hours
$date = isset($_POST['operating_date']) && $_POST['operating_date'] ? $_POST['operating_date'] : date('Y-m-d');
$start = isset($_POST['operating_start']) ? $_POST['operating_start'] : '';
$end = isset($_POST['operating_end']) ? $_POST['operating_end'] : '';

if (!$start || !$end) {
    echo json_encode(['success' => false, 'message' => 'Operating hours required.']);
    exit();
}

// Upsert by date
$stmt = $conn->prepare('REPLACE INTO system_settings (operating_date, operating_start, operating_end) VALUES (?, ?, ?)');
$stmt->bind_param('sss', $date, $start, $end);
if ($stmt->execute()) {
    // Log operating hours update for notification (safe, with error_log)
    $admin = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Admin';
    $details = "Updated operating hours to $start - $end";
    $log = $conn->prepare("INSERT INTO admin_slot_logs (admin, action, details, log_time) VALUES (?, 'update_hours', ?, NOW())");
    if ($log) {
        $log->bind_param('ss', $admin, $details);
        if (!$log->execute()) {
            error_log('Failed to insert update_hours log: ' . $log->error);
            error_log('DEBUG UPDATE_HOURS: admin=' . $admin . ' details=' . $details);
        } else {
            error_log('DEBUG UPDATE_HOURS: Successfully inserted update_hours log for admin=' . $admin);
        }
    } else {
        error_log('Failed to prepare update_hours log statement: ' . $conn->error);
        error_log('DEBUG UPDATE_HOURS: admin=' . $admin . ' details=' . $details);
    }
    echo json_encode(['success' => true, 'message' => 'Settings saved.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to save settings. MySQL error: ' . $conn->error]);
}
$stmt->close();
$conn->close();
