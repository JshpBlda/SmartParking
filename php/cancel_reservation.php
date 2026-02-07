<?php
// DEBUG: Enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include 'db.php';
header('Content-Type: application/json');

// Accept JSON body
$input = json_decode(file_get_contents('php://input'), true);
$reservation_id = isset($input['reservation_id']) ? intval($input['reservation_id']) : null;
if (!$reservation_id) {
    echo json_encode(['success' => false, 'error' => 'Missing reservation_id.']);
    exit;
}
// Find reservation by id, status can be 'reserved', 'approved', or 'updated'
$stmt = $conn->prepare("SELECT slot_id, status FROM reservation WHERE id = ? AND status IN ('reserved', 'approved', 'updated') LIMIT 1");
$stmt->bind_param('i', $reservation_id);
$stmt->execute();
$res = $stmt->get_result();
if ($res->num_rows === 0) {
    echo json_encode(['success' => false, 'error' => 'Reservation not found or not cancellable.']);
    exit;
}
$row = $res->fetch_assoc();
$slot_id = $row['slot_id'];
// Cancel reservation: itago ang dating status sa status_updated, gawing 'cancelled' ang status, at gawing available ang slot
$conn->begin_transaction();
$ok1 = false;
$ok2 = false;
$update = $conn->prepare("UPDATE reservation SET status_updated = status, status = 'cancelled' WHERE id = ?");
$update->bind_param('i', $reservation_id);
if ($update->execute()) {
    $ok1 = true;
    $update_slot = $conn->prepare("UPDATE parking_slots SET status = 'available' WHERE id = ?");
    $update_slot->bind_param('i', $slot_id);
    if ($update_slot->execute()) {
        $ok2 = true;
    }
}
if ($ok1 && $ok2) {
    $conn->commit();
    // Log cancellation for notification (safe, with error_log)
    $actor = (isset($_SESSION['is_admin']) && $_SESSION['is_admin']) ? 'admin' : 'user';
    if ($actor === 'admin') {
        $actor_name = isset($_SESSION['admin_username']) ? $_SESSION['admin_username'] : 'Admin';
    } else {
        $actor_name = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'User';
    }
    // Use user_id from input, session, or fallback
    if ($actor === 'admin') {
        $user_id = isset($input['user_id']) ? $input['user_id'] : (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'User');
        $details = "Admin $actor_name cancelled reservation of user $user_id (ID: $reservation_id)";
    } else {
        $user_id = isset($input['user_id']) ? $input['user_id'] : (isset($_SESSION['user_id']) ? $_SESSION['user_id'] : 'User');
        $details = "User $user_id cancelled reservation (ID: $reservation_id)";
        $actor_name = $user_id;
    }
    $log = $conn->prepare("INSERT INTO admin_slot_logs (admin, action, details, log_time) VALUES (?, 'cancel', ?, NOW())");
    if ($log) {
        $log->bind_param('ss', $actor_name, $details);
        if (!$log->execute()) {
            error_log('Failed to insert cancel log: ' . $log->error);
            error_log('DEBUG CANCEL: actor_name=' . $actor_name . ' details=' . $details);
        } else {
            error_log('DEBUG CANCEL: Successfully inserted cancel log for actor_name=' . $actor_name);
        }
    } else {
        error_log('Failed to prepare cancel log statement: ' . $conn->error);
        error_log('DEBUG CANCEL: actor_name=' . $actor_name . ' details=' . $details);
    }
    echo json_encode(['success' => true]);
} else {
    $conn->rollback();
    echo json_encode(['success' => false, 'error' => 'Failed to cancel.']);
}
?>
