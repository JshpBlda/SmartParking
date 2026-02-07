<?php
error_log('[DEBUG add_slot.php] FILE CALLED: ' . json_encode($_POST));
include 'db.php';
session_start();
header('Content-Type: application/json');
$status = $_POST['status'] ?? 'available';
// Get area_id from POST
$slot_number = $_POST['slot_number'] ?? '';
$status = $_POST['status'] ?? 'available';
$area_id = isset($_POST['area_id']) ? intval($_POST['area_id']) : 0;

// Role-based access control: Only admin can add slots
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    echo json_encode([
        'success' => false,
        'message' => 'Only admin can add parking slots.',
        'session' => $_SESSION,
        'debug' => [
            'post' => $_POST,
            'session' => $_SESSION,
            'msg' => 'Role not allowed.'
        ]
    ]);
    exit();
}
if($slot_number && $area_id) {
    $vehicle_type = isset($_POST['vehicle_type']) ? $_POST['vehicle_type'] : 'car';
    $stmt = $conn->prepare("INSERT INTO parking_slots (slot_number, status, area_id, vehicle_type) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssis", $slot_number, $status, $area_id, $vehicle_type);
        // DEBUG: Log start
        error_log("[DEBUG add_slot] Start add slot: " . json_encode($_POST));
    if($stmt->execute()) {
        // Direktang mag-log ng admin action (walang curl)
        error_log('DEBUG LOG ADD_SLOT: SESSION=' . print_r($_SESSION, true));
        if (isset($_SESSION['admin_full_name'])) {
            $admin = $_SESSION['admin_full_name'];
            $action = 'add';
            $details = 'Admin ' . $admin . ' added parking slot #' . $slot_number . ' on ' . date('Y-m-d H:i:s');
            $now = date('Y-m-d H:i:s');
            $log_stmt = $conn->prepare("INSERT INTO admin_slot_logs (admin, action, details, log_time) VALUES (?, ?, ?, ?)");
            if ($log_stmt) {
                $log_stmt->bind_param('ssss', $admin, $action, $details, $now);
                $log_stmt->execute();
                error_log('DEBUG LOG ADD_SLOT: admin=' . $admin . ' action=' . $action . ' details=' . $details . ' now=' . $now);
                $log_stmt->close();
            } else {
                error_log('DEBUG LOG ADD_SLOT: FAILED TO PREPARE LOG STATEMENT: ' . $conn->error);
            }
        } else {
            error_log('DEBUG LOG ADD_SLOT: admin_full_name not set in session, fallback log');
        }
        echo json_encode([
            'success' => true,
            'message' => 'Slot added successfully!',
            'session' => $_SESSION,
            'debug' => isset($admin) ? [
                'admin' => $admin,
                'action' => $action ?? null,
                'details' => $details ?? null,
                'now' => $now ?? null,
                'post' => $_POST,
                'session_full' => $_SESSION
            ] : [
                'admin_full_name not set in session',
                'post' => $_POST,
                'session_full' => $_SESSION
            ]
        ]);
    } else {
        echo json_encode([
            'success' => false,
            'message' => 'Error adding slot.',
            'session' => $_SESSION,
            'debug' => [
                'post' => $_POST,
                'session' => $_SESSION,
                'sql_error' => $stmt->error,
                'msg' => 'Error adding slot.'
            ]
        ]);
    }
    $stmt->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Slot number and area required.',
        'session' => $_SESSION,
        'debug' => [
            'post' => $_POST,
            'session' => $_SESSION,
            'msg' => 'Slot number and area required.'
        ]
    ]);
}
?>
