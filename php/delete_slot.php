<?php
error_log('[DEBUG delete_slot.php] FILE CALLED: ' . json_encode($_POST));
include 'db.php';
session_start();
// DEBUG: Log start
error_log("[DEBUG delete_slot] Start delete slot: " . json_encode($_POST));
header('Content-Type: application/json');
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
if($id) {
    // Role-based access control: Only admin can delete slots
    if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
        echo json_encode([
            'success' => false,
            'message' => 'Only admin can delete parking slots.',
            'session' => $_SESSION,
            'debug' => [
                'post' => $_POST,
                'session' => $_SESSION,
                'msg' => 'Role not allowed.'
            ]
        ]);
        exit();
    }
    // Delete all reservations linked to this slot first
    $delRes = $conn->prepare("DELETE FROM reservation WHERE slot_id = ?");
    $delRes->bind_param("i", $id);
    $delRes->execute();
    $delRes->close();

    // Now delete the slot itself
    // Get slot number for log
    $slot_number = '';
    $getSlot = $conn->prepare("SELECT slot_number FROM parking_slots WHERE id = ?");
    $getSlot->bind_param("i", $id);
    $getSlot->execute();
    $getSlot->bind_result($slot_number);
    $getSlot->fetch();
    $getSlot->close();
    $stmt = $conn->prepare("DELETE FROM parking_slots WHERE id = ?");
    $stmt->bind_param("i", $id);
    if($stmt->execute()) {
        // Direktang mag-log ng admin action (walang curl)
        error_log('DEBUG LOG DELETE_SLOT: SESSION=' . print_r($_SESSION, true));
        if (isset($_SESSION['admin_full_name'])) {
            $admin = $_SESSION['admin_full_name'];
            $action = 'remove';
            $details = 'Admin ' . $admin . ' deleted parking slot #' . $slot_number . ' on ' . date('Y-m-d H:i:s');
            $now = date('Y-m-d H:i:s');
            $log_stmt = $conn->prepare("INSERT INTO admin_slot_logs (admin, action, details, log_time) VALUES (?, ?, ?, ?)");
            if ($log_stmt) {
                $log_stmt->bind_param('ssss', $admin, $action, $details, $now);
                $log_stmt->execute();
                // After log insert
                if (isset($stmt_log)) {
                    if ($stmt_log->error) {
                        error_log("[DEBUG delete_slot] Log insert error: " . $stmt_log->error);
                    } else {
                        error_log("[DEBUG delete_slot] Log insert success");
                    }
                }
                error_log('DEBUG LOG DELETE_SLOT: admin=' . $admin . ' action=' . $action . ' details=' . $details . ' now=' . $now);
                $log_stmt->close();
            } else {
                error_log('DEBUG LOG DELETE_SLOT: FAILED TO PREPARE LOG STATEMENT: ' . $conn->error);
            }
        } else {
            error_log('DEBUG LOG DELETE_SLOT: admin_full_name not set in session, fallback log');
        }
        echo json_encode([
            'success' => true,
            'message' => 'Slot deleted successfully!',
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
            'message' => 'Error deleting slot.',
            'session' => $_SESSION,
            'debug' => [
                'post' => $_POST,
                'session' => $_SESSION,
                'sql_error' => $stmt->error,
                'msg' => 'Error deleting slot.'
            ]
        ]);
    }
    $stmt->close();
} else {
    echo json_encode([
        'success' => false,
        'message' => 'Invalid slot ID.',
        'session' => $_SESSION,
        'debug' => [
            'post' => $_POST,
            'session' => $_SESSION,
            'msg' => 'Invalid slot ID.'
        ]
    ]);
}
?>
