<?php
require_once 'db.php';
header('Content-Type: application/json');

$plate = isset($_POST['plate_number']) ? trim($_POST['plate_number']) : '';
$slot = isset($_POST['slot']) ? trim($_POST['slot']) : '';


if ($slot === '') {
    error_log('[DEBUG] log_plate_entry.php: Missing slot.');
    echo json_encode(['success' => false, 'message' => 'Missing slot.']);
    exit;
}

// Always log entry, even if plate is blank
$stmt = $conn->prepare('INSERT INTO entry_logs (slot, plate_number) VALUES (?, ?)');
$stmt->bind_param('ss', $slot, $plate);
$stmt->execute();
$stmt->close();

// If no plate detected, remove warnings for all reservations in this slot
if ($plate === '') {
    error_log('[DEBUG] log_plate_entry.php: No plate detected for slot ' . $slot);
    // Hanapin lahat ng active reservation sa slot na ito
    // Kunin ang slot_number ng slot na ito
    $slot_number = $slot;
    $get_slot_stmt = $conn->prepare("SELECT slot_number FROM parking_slots WHERE id = ? OR slot_number = ? LIMIT 1");
    $get_slot_stmt->bind_param('is', $slot, $slot);
    $get_slot_stmt->execute();
    $get_slot_result = $get_slot_stmt->get_result();
    if ($get_slot_row = $get_slot_result->fetch_assoc()) {
        $slot_number = $get_slot_row['slot_number'];
    }
    $get_slot_stmt->close();
    // Delete ALL warnings for this slot (expected_slot or actual_slot matches)
    $del_stmt = $conn->prepare("DELETE FROM user_warnings WHERE expected_slot = ? OR actual_slot = ?");
    $del_stmt->bind_param('ss', $slot_number, $slot_number);
    $del_stmt->execute();
    $del_stmt->close();
    error_log('[DEBUG] log_plate_entry.php: Warnings cleared for slot ' . $slot_number);
    echo json_encode(['success' => true, 'message' => 'No plate detected. Warnings cleared for this slot.']);
    $conn->close();
    exit;
}

$stmt = $conn->prepare('INSERT INTO entry_logs (slot, plate_number) VALUES (?, ?)');
$stmt->bind_param('ss', $slot, $plate);
$success = $stmt->execute();


if ($success) {
    // --- BEGIN: Warning logic for wrong slot detection ---
    // 1. Hanapin ang reservation ng plate na ito na active (reserved/approved/occupied)
    $res_stmt = $conn->prepare("SELECT r.user_id, r.slot_id, s.slot_number FROM reservation r JOIN parking_slots s ON r.slot_id = s.id WHERE LOWER(REPLACE(r.plate_number, ' ', '')) = ? AND r.status IN ('reserved','approved','occupied') LIMIT 1");
    $plate_clean = strtolower(str_replace(' ', '', $plate));
    $res_stmt->bind_param('s', $plate_clean);
    $res_stmt->execute();
    $res_result = $res_stmt->get_result();
    if ($res_row = $res_result->fetch_assoc()) {
        $expected_slot_id = $res_row['slot_id'];
        $expected_slot_number = $res_row['slot_number'];
        // Kunin ang slot_number ng actual slot
        $actual_slot_stmt = $conn->prepare("SELECT slot_number FROM parking_slots WHERE id = ? OR slot_number = ? LIMIT 1");
        $actual_slot_stmt->bind_param('is', $slot, $slot);
        $actual_slot_stmt->execute();
        $actual_slot_result = $actual_slot_stmt->get_result();
        $actual_slot_number = $slot;
        if ($actual_slot_row = $actual_slot_result->fetch_assoc()) {
            $actual_slot_number = $actual_slot_row['slot_number'];
        }
        $user_id = $res_row['user_id'];
        // --- WARNING LOGIC ---
        if ($expected_slot_id != $slot && $expected_slot_number != $actual_slot_number) {
            // Plate detected in wrong slot: ensure only one warning exists
            // Delete any existing warning for this user/plate first
            // Delete ALL warnings for this user/plate (in case of duplicates)
            $del_stmt = $conn->prepare("DELETE FROM user_warnings WHERE user_id = ? AND plate_number = ?");
            $del_stmt->bind_param('is', $user_id, $plate);
            $del_stmt->execute();
            while ($conn->affected_rows > 0) { // repeat until all are gone
                $del_stmt->execute();
            }
            $del_stmt->close();
            // Insert new warning
            $message = 'Warning: Nasa maling parking slot ka! (Expected: ' . $expected_slot_number . ', Actual: ' . $actual_slot_number . ')';
            $warn_stmt = $conn->prepare("INSERT INTO user_warnings (user_id, plate_number, expected_slot, actual_slot, message) VALUES (?, ?, ?, ?, ?)");
            $warn_stmt->bind_param('issss', $user_id, $plate, $expected_slot_number, $actual_slot_number, $message);
            $warn_stmt->execute();
            $warn_stmt->close();
        } else {
            // Plate detected in correct slot: delete any warning for this user/plate
            $del_stmt = $conn->prepare("DELETE FROM user_warnings WHERE user_id = ? AND plate_number = ?");
            $del_stmt->bind_param('is', $user_id, $plate);
            $del_stmt->execute();
            $del_stmt->close();
        }
        $actual_slot_stmt->close();
        // --- END WARNING LOGIC ---
        // --- REMOVE WARNING IF PLATE IS NOT DETECTED IN ANY WRONG SLOT ---
        // Check if plate is detected in any wrong slot in entry_logs (latest detection only)
        $check_wrong_sql = "SELECT slot FROM entry_logs WHERE plate_number = ? ORDER BY detected_time DESC, id DESC LIMIT 1";
        $check_wrong_stmt = $conn->prepare($check_wrong_sql);
        $check_wrong_stmt->bind_param('s', $plate);
        $check_wrong_stmt->execute();
        $check_wrong_result = $check_wrong_stmt->get_result();
        if ($check_wrong_row = $check_wrong_result->fetch_assoc()) {
            $latest_slot = $check_wrong_row['slot'];
            // Get slot_number for latest_slot
            $latest_slot_number = $latest_slot;
            $get_slot_stmt = $conn->prepare("SELECT slot_number FROM parking_slots WHERE id = ? OR slot_number = ? LIMIT 1");
            $get_slot_stmt->bind_param('is', $latest_slot, $latest_slot);
            $get_slot_stmt->execute();
            $get_slot_result = $get_slot_stmt->get_result();
            if ($get_slot_row = $get_slot_result->fetch_assoc()) {
                $latest_slot_number = $get_slot_row['slot_number'];
            }
            // If latest detection is NOT in wrong slot, delete warning
            if ($expected_slot_id == $latest_slot || $expected_slot_number == $latest_slot_number) {
                // Delete ALL warnings for this user/plate (in case of duplicates)
                $del_stmt = $conn->prepare("DELETE FROM user_warnings WHERE user_id = ? AND plate_number = ?");
                $del_stmt->bind_param('is', $user_id, $plate_number);
                $del_stmt->execute();
                while ($conn->affected_rows > 0) { // repeat until all are gone
                    $del_stmt->execute();
                }
                $del_stmt->close();
            }
            $get_slot_stmt->close();
        } else {
            // No detection at all, delete warning
            $del_stmt3 = $conn->prepare("DELETE FROM user_warnings WHERE user_id = ? AND plate_number = ?");
            $del_stmt3->bind_param('is', $user_id, $plate);
            $del_stmt3->execute();
            $del_stmt3->close();
        }
        $check_wrong_stmt->close();
        // --- END REMOVE WARNING ---
    }
    $res_stmt->close();
    // --- END: Warning logic ---
    echo json_encode(['success' => true, 'message' => 'Entry logged.']);
} else {
    echo json_encode(['success' => false, 'message' => 'DB insert failed.']);
}
$stmt->close();
$conn->close();
