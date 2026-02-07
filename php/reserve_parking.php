
<?php
date_default_timezone_set('Asia/Manila');
// TEMP: Enable error display for debugging
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
// Log all input for debugging
file_put_contents(__DIR__ . '/debug_reserve_input.log', print_r([
    'POST' => $_POST,
    'GET' => $_GET,
    'INPUT' => file_get_contents("php://input")
], true), FILE_APPEND);

session_start();
if (!file_exists(__DIR__ . '/db.php')) {
    error_log('DEBUG RESERVE: db.php not found at ' . __DIR__ . '/db.php');
    echo json_encode(["error" => "Database config file missing. Please contact admin."]);
    exit;
}
require_once __DIR__ . '/db.php';
if (!isset($conn) || !$conn) {
    error_log('DEBUG RESERVE: Database connection ($conn) is not set or is null!');
    echo json_encode(["error" => "Database connection error. Please contact admin."]);
    exit;
}
header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);
if (!isset($data['user_id'], $data['slot_id'], $data['reservation_date'], $data['start_time'], $data['end_time'])) {
    echo json_encode(["error" => "Error Wrong User ID"]);
    exit;
}


// Check login
if (!isset($_SESSION['user_id'])) {
    echo json_encode(["error" => "Not logged in. Please login first."]);
    exit;
}

// If admin or staff, allow booking for any user_id
if (isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'staff'])) {
    $user_id = $data['user_id'];
} else {
    $session_user_id = $_SESSION['user_id'];
    $form_user_id = $data['user_id'];
    if ($form_user_id !== $session_user_id) {
        echo json_encode(["error" => "User ID mismatch. You can only reserve using your own account."]);
        exit;
    }
    $user_id = $session_user_id;
}


// Kunin ang slot_id mula sa form
$slot_id_input = $data['slot_id'];
$slot_number = '';
// Hanapin ang tunay na slot_number mula sa database
$find_sql = "SELECT id, slot_number FROM parking_slots WHERE id = ? OR slot_number = ? LIMIT 1";
$find_stmt = $conn->prepare($find_sql);
$find_stmt->bind_param("is", $slot_id_input, $slot_id_input);
$find_stmt->execute();
$find_result = $find_stmt->get_result();
if ($find_result->num_rows === 0) {
    error_log("DEBUG: Slot not found for slot_id or slot_number=$slot_id_input");
    echo json_encode(["error" => "Parking slot not found."]);
    exit;
}
$slot = $find_result->fetch_assoc();
$slot_id = $slot['id'];
$slot_number = $slot['slot_number'];
$reservation_date = $data['reservation_date'];
$start_time = $data['start_time'];
$end_time = $data['end_time'];
// Ensure time is in HH:MM:SS format
if (strlen($start_time) === 5) $start_time .= ':00';
if (strlen($end_time) === 5) $end_time .= ':00';

// --- Operating hours validation ---
// Fetch operating hours for the reservation date
$stmt = $conn->prepare("SELECT operating_start, operating_end FROM system_settings WHERE operating_date = ? LIMIT 1");
$stmt->bind_param('s', $reservation_date);
$stmt->execute();
$result = $stmt->get_result();
if ($row = $result->fetch_assoc()) {
    $operating_start = $row['operating_start'];
    $operating_end = $row['operating_end'];
} else {
    // fallback: use default hours if not set for date
    $operating_start = '08:00:00';
    $operating_end = '17:00:00';
}
$start_ts = strtotime($start_time);
$end_ts = strtotime($end_time);
$op_start_ts = strtotime($operating_start);
$op_end_ts = strtotime($operating_end);
if ($start_ts < $op_start_ts || $end_ts > $op_end_ts) {
    echo json_encode([
        "error" => "Reservation failed. Booking time is outside of operating hours (" . date('g:i A', $op_start_ts) . " to " . date('g:i A', $op_end_ts) . ") for " . date('F j, Y', strtotime($reservation_date)) . "."
    ]);
    exit;
}
// --- END operating hours validation ---

// Validate reservation_date
if (!$reservation_date || $reservation_date === '0000-00-00' || $reservation_date === '0001-10-10') {
    echo json_encode(["error" => "Invalid reservation date. Please select a valid date."]);
    exit;
}

// Validate time range
if (strtotime($end_time) <= strtotime($start_time)) {
    echo json_encode(["error" => "End time must be after start time."]);
    exit;
}
if (strlen($end_time) === 5) $end_time .= ':00';

// DEBUG: Log all incoming data for A1 and Outside 1
if ($slot_number === 'A1' || $slot_number === 'Outside 1') {
    error_log("DEBUG: Incoming reservation for $slot_number | user_id=$user_id | date=$reservation_date | start=$start_time | end=$end_time");
}

// Check if user_id exists in registration table, unless admin or staff
if (!(isset($_SESSION['role']) && in_array($_SESSION['role'], ['admin', 'staff']))) {
    $check_user = $conn->prepare("SELECT user_id FROM registration WHERE user_id = ?");
    $check_user->bind_param("s", $user_id);
    $check_user->execute();
    $check_user->store_result();
    if ($check_user->num_rows === 0) {
        echo json_encode(["error" => "User ID not found. Please register first."]);
        exit;
    }
}


// DEBUG: Log slot_number and slot_id for A1/Outside 1
if ($slot_number === 'A1' || $slot_number === 'Outside 1') {
    error_log("DEBUG: Found slot_number=$slot_number, slot_id=$slot_id");
}


// Check for overlapping reservation for same slot, date, and time range


// Check for overlapping reservation for the same slot


$check_res_sql = "SELECT id FROM reservation WHERE slot_id = ? AND reservation_date = ? AND status IN ('reserved','occupied','approved') AND ((start_time < ? AND end_time > ?))";
$check_res_stmt = $conn->prepare($check_res_sql);
$check_res_stmt->bind_param("isss", $slot_id, $reservation_date, $end_time, $start_time);
$check_res_stmt->execute();
$check_res_stmt->store_result();
if ($check_res_stmt->num_rows > 0) {
    $conflicts = [];
    $check_res_stmt->bind_result($conflict_id);
    while ($check_res_stmt->fetch()) {
        $conflicts[] = $conflict_id;
    }
    echo json_encode(["error" => "Parking slot is already reserved or occupied for this date and time range."]);
    exit;
}

// Insert reservation with status
// Get plate number from registration
$plate_number = '';
$plate_stmt = $conn->prepare("SELECT plate_number FROM registration WHERE user_id = ? LIMIT 1");
$plate_stmt->bind_param("s", $user_id);
$plate_stmt->execute();
$plate_result = $plate_stmt->get_result();
if ($plate_row = $plate_result->fetch_assoc()) {
    $plate_number = $plate_row['plate_number'];
}

// Insert reservation with plate number
$reserve_sql = "INSERT INTO reservation (user_id, slot_id, reservation_date, start_time, end_time, plate_number, status) VALUES (?, ?, ?, ?, ?, ?, 'reserved')";
$reserve_stmt = $conn->prepare($reserve_sql);
if (!$reserve_stmt) {
    echo json_encode(["error" => "Prepare failed: " . $conn->error]);
    exit;
}
$reserve_stmt->bind_param("sissss", $user_id, $slot_id, $reservation_date, $start_time, $end_time, $plate_number);
if ($reserve_stmt->execute()) {
    // Reservation successful
    // Log reservation for notification (with debug)
    $details = "User $user_id reserved parking slot #$slot_number on " . date('Y-m-d H:i:s');
    error_log('DEBUG RESERVE: Attempting to log reservation. user_id=' . $user_id . ' details=' . $details);
    $now = date('Y-m-d H:i:s');
    $log = $conn->prepare("INSERT INTO admin_slot_logs (admin, action, details, log_time) VALUES (?, 'reserve', ?, ?)");
    if ($log) {
        $log->bind_param('sss', $user_id, $details, $now);
        if (!$log->execute()) {
            error_log('DEBUG RESERVE: Failed to insert reserve log: ' . $log->error);
            error_log('DEBUG RESERVE: user_id=' . $user_id . ' details=' . $details);
        } else {
            error_log('DEBUG RESERVE: Successfully inserted reserve log for user_id=' . $user_id);
        }
    } else {
        error_log('DEBUG RESERVE: Failed to prepare reserve log statement: ' . $conn->error);
        error_log('DEBUG RESERVE: user_id=' . $user_id . ' details=' . $details);
    }
    // Update slot status and reservation status to 'reserved'
    $update_sql = "UPDATE parking_slots SET status='reserved' WHERE id = ?";
    $update_stmt = $conn->prepare($update_sql);
    $update_stmt->bind_param("i", $slot_id);
    $update_stmt->execute();
    // Make sure reservation status is also 'reserved' (redundant, but for sync)
    $res_id = $reserve_stmt->insert_id;
    $update_res_sql = "UPDATE reservation SET status='reserved' WHERE id = ?";
    $update_res_stmt = $conn->prepare($update_res_sql);
    $update_res_stmt->bind_param("i", $res_id);
    $update_res_stmt->execute();
    echo json_encode([
        "success" => true,
        "message" => "Parking slot reserved successfully.",
        "reservation_id" => $res_id,
        "slot_number" => $slot_number
    ]);
    exit;
} else {
    echo json_encode(["error" => "Reservation failed. Please try again."]);
    exit;
}
