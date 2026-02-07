<?php
include 'db.php';
session_start();
header('Content-Type: application/json');
$id = isset($_POST['id']) ? intval($_POST['id']) : 0;
$slot_number = $_POST['slot_number'] ?? '';
$status = $_POST['status'] ?? '';
if($id && $slot_number && $status) {
    $stmt = $conn->prepare("UPDATE parking_slots SET slot_number = ?, status = ? WHERE id = ?");
    $stmt->bind_param("ssi", $slot_number, $status, $id);
    if($stmt->execute()) {
        // Log admin action
        if (isset($_SESSION['admin_full_name'])) {
            $admin = $_SESSION['admin_full_name'];
            $action = 'edit';
            $details = 'Edited slot (' . $slot_number . ')';
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, 'http://' . $_SERVER['HTTP_HOST'] . dirname($_SERVER['PHP_SELF']) . '/admin_slot_action_log.php');
            curl_setopt($ch, CURLOPT_POST, 1);
            curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query(['admin' => $admin, 'action' => $action, 'details' => $details]));
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_exec($ch);
            curl_close($ch);
        }
        echo json_encode(['success' => true, 'message' => 'Slot updated successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating slot.']);
    }
    $stmt->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid input.']);
}
?>
