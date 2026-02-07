
<?php
require_once 'db.php';
header('Content-Type: application/json');

// --- AUTO-CANCEL LOGIC ---
$now = date('Y-m-d H:i:s');
// Debug: log PHP and MySQL time
$debug_time = 'PHP: ' . $now . "\n";
$q = $conn->query("SELECT NOW() as mysql_now");
if ($q) {
    $row = $q->fetch_assoc();
    $debug_time .= 'MySQL: ' . $row['mysql_now'] . "\n";
}
file_put_contents(__DIR__ . '/debug_time.log', $debug_time, FILE_APPEND);

// Debug: log query result for auto-cancel
$debug_sql = "SELECT id, user_id, start_time, status, checked_in_at, TIMESTAMPDIFF(MINUTE, start_time, '$now') as diff FROM reservation WHERE status = 'reserved' AND checked_in_at IS NULL";
$debug_result = $conn->query($debug_sql);
$debug_rows = [];
if ($debug_result && $debug_result->num_rows > 0) {
    while ($r = $debug_result->fetch_assoc()) {
        $debug_rows[] = $r;
    }
}
file_put_contents(__DIR__ . '/debug_time.log', print_r($debug_rows, true) . "\n", FILE_APPEND);
// Auto-cancel reservations if user did not check-in within 10 minutes of start_time

$sql_cancel = "UPDATE reservation SET status='cancelled', auto_cancelled_at='$now' WHERE status NOT IN ('cancelled', 'exited') AND checked_in_at IS NULL AND TIMESTAMPDIFF(MINUTE, start_time, '$now') > 10";
$result_cancel = mysqli_query($conn, $sql_cancel);
$affected_rows = mysqli_affected_rows($conn);
file_put_contents(__DIR__ . '/debug_auto_cancel.log', date('Y-m-d H:i:s') . " | Auto-cancel affected rows: $affected_rows\n", FILE_APPEND);

// --- NOTIFICATION LOGIC: 5 minutes or less before auto-cancel ---
$sql_warning = "SELECT r.id, r.user_id, r.start_time FROM reservation r WHERE r.status NOT IN ('cancelled', 'exited') AND r.checked_in_at IS NULL AND TIMESTAMPDIFF(MINUTE, r.start_time, '$now') BETWEEN 0 AND 5";
$result_warning = $conn->query($sql_warning);
if ($result_warning && $result_warning->num_rows > 0) {
    while ($row = $result_warning->fetch_assoc()) {
        $notif_user_id = $row['user_id'];
        $notif_message = 'Reminder: You have 5 minutes left to check-in for your parking reservation before it is automatically cancelled.';
        // Check if notification already exists for this reservation and message (to avoid duplicate)
        $check_notif = $conn->prepare("SELECT id FROM notifications WHERE user_id = ? AND message = ? AND is_read = 0 AND DATE(created_at) = CURDATE()");
        $check_notif->bind_param('ss', $notif_user_id, $notif_message);
        $check_notif->execute();
        $check_notif->store_result();
        if ($check_notif->num_rows == 0) {
            $stmt = $conn->prepare("INSERT INTO notifications (user_id, message) VALUES (?, ?)");
            $stmt->bind_param('ss', $notif_user_id, $notif_message);
            $stmt->execute();
            $stmt->close();
        }
        $check_notif->close();
    }
}


// Fetch reservation entries (status: reserved, approved, occupied)

$sql = "SELECT r.id, r.user_id, r.plate_number, r.status, r.slot_id FROM reservation r WHERE r.status IN ('reserved','approved','occupied') ORDER BY r.reservation_date DESC, r.start_time DESC LIMIT 50";
$result = $conn->query($sql);
$data = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $plate = $conn->real_escape_string($row['plate_number']);
        $slot = $conn->real_escape_string($row['slot_id']);
        // Get slot_number from parking_slots
        $slot_number = '';
        $slotnum_stmt = $conn->prepare("SELECT slot_number FROM parking_slots WHERE id = ? LIMIT 1");
        $slotnum_stmt->bind_param('s', $slot);
        $slotnum_stmt->execute();
        $slotnum_result = $slotnum_stmt->get_result();
        if ($slotnum_row = $slotnum_result->fetch_assoc()) {
            $slot_number = $slotnum_row['slot_number'];
        }
        $slotnum_stmt->close();
        $slot_status = '';
        $warning = '';
        // Always reset detection variables for each reservation row
        $found_in_correct_slot = false;
        $wrong_slot = null;
        $latest_plate_raw = '';
        // Debug fields
        $debug_latest_plate_raw = '';
        $debug_latest_plate = '';
        $debug_expected_plate = '';
        // New logic: Find latest detection time of this reserved plate in ANY slot
        $expected_plate = strtolower(str_replace(' ', '', $plate));
        $latest_time_sql = "SELECT MAX(detected_time) as max_time FROM entry_logs WHERE LOWER(REPLACE(plate_number, ' ', '')) = '$expected_plate'";
        $latest_time_result = $conn->query($latest_time_sql);
        $latest_time = null;
        if ($latest_time_result && $latest_time_result->num_rows > 0) {
            $latest_time_row = $latest_time_result->fetch_assoc();
            $latest_time = $latest_time_row['max_time'];
        }
        // Get today's date (format: Y-m-d)
        $today = date('Y-m-d');
        // Get reservation date (if available)
        $reservation_date_sql = "SELECT reservation_date FROM reservation WHERE id = '" . $row['id'] . "' LIMIT 1";
        $reservation_date_result = $conn->query($reservation_date_sql);
        $reservation_date = $today;
        if ($reservation_date_result && $reservation_date_result->num_rows > 0) {
            $reservation_date_row = $reservation_date_result->fetch_assoc();
            $reservation_date = $reservation_date_row['reservation_date'];
        }
        $is_today_detection = false;
        if ($latest_time) {
            // Check if latest detection is today or matches reservation date
            $detected_date = date('Y-m-d', strtotime($latest_time));
            if ($detected_date === $today || $detected_date === $reservation_date) {
                $is_today_detection = true;
            }
        }
        if ($latest_time && $is_today_detection) {
            // Get all detections of this plate at the latest detected_time
            $batch_sql = "SELECT slot, plate_number FROM entry_logs WHERE LOWER(REPLACE(plate_number, ' ', '')) = '$expected_plate' AND detected_time = '$latest_time'";
            $batch_result = $conn->query($batch_sql);
            if ($batch_result && $batch_result->num_rows > 0) {
                while ($rowb = $batch_result->fetch_assoc()) {
                    if ($rowb['slot'] == $slot) {
                        $found_in_correct_slot = true;
                        $latest_plate_raw = $rowb['plate_number'];
                        break;
                    } else {
                        $wrong_slot = $rowb['slot'];
                        $latest_plate_raw = $rowb['plate_number'];
                    }
                }
            }
            $latest_plate = strtolower(str_replace(' ', '', $latest_plate_raw));
            $debug_latest_plate_raw = $latest_plate_raw;
            $debug_latest_plate = $latest_plate;
            $debug_expected_plate = $expected_plate;
            if ($latest_plate_raw === '' || $latest_plate_raw === null) {
                $slot_status = 'No Plate Detected';
            } else if ($found_in_correct_slot) {
                $slot_status = 'Tama ang Slot';
            } else if ($wrong_slot !== null) {
                $slot_status = 'Mali ang Slot';
                // Get slot_number of detected_slot for warning
                $wrong_slot_number = $wrong_slot;
                $wrong_slot_stmt = $conn->prepare("SELECT slot_number FROM parking_slots WHERE id = ? LIMIT 1");
                $wrong_slot_stmt->bind_param('s', $wrong_slot);
                $wrong_slot_stmt->execute();
                $wrong_slot_result = $wrong_slot_stmt->get_result();
                if ($wrong_slot_row = $wrong_slot_result->fetch_assoc()) {
                    $wrong_slot_number = $wrong_slot_row['slot_number'];
                }
                $wrong_slot_stmt->close();
                $warning = 'Warning: Plate detected in wrong slot! (Detected in: ' . $wrong_slot_number . ')';
            } else {
                $slot_status = 'No Plate Detected';
            }
        } else {
            // If there is no detection at all for this plate, always show No Plate Detected
            $slot_status = 'No Plate Detected';
        }
        $data[] = [
            'id' => $row['id'],
            'user_id' => $row['user_id'],
            'plate_number' => $row['plate_number'],
            'slot_number' => $slot_number,
            'status' => $row['status'],
            'slot_status' => $slot_status,
            'warning' => $warning,
            // Debug fields
            'debug_latest_plate_raw' => $debug_latest_plate_raw,
            'debug_latest_plate' => $debug_latest_plate,
            'debug_expected_plate' => $debug_expected_plate,
            'debug_latest_time' => $latest_time,
            'debug_detected_date' => isset($detected_date) ? $detected_date : null,
            'debug_is_today_detection' => isset($is_today_detection) ? $is_today_detection : null
        ];
    }
}
$conn->close();
echo json_encode(['data' => $data]);
