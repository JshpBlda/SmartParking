<?php
header('Content-Type: application/json');
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
include_once 'db.php';

// Get user message and date (if any)
$debug_log = 'chatbot_api_debug.log';
$debug_info = date('Y-m-d H:i:s') . " | user_id: $user_id | message: $message | response: $response\n";
file_put_contents($debug_log, $debug_info, FILE_APPEND);
$user_id = '';
if (isset($_SESSION['user_id'])) {
    $user_id = $conn->real_escape_string($_SESSION['user_id']);
} elseif (isset($_GET['user_id'])) {
    $user_id = $conn->real_escape_string($_GET['user_id']);
} elseif (isset($_POST['user_id'])) {
    $user_id = $conn->real_escape_string($_POST['user_id']);
}
$message = isset($_GET['message']) ? trim($_GET['message']) : '';
$date = isset($_GET['date']) ? trim($_GET['date']) : '';

// If no date, use today
if ($date === '') {
    $date = date('Y-m-d');
}


// Check AI status for this user
$is_ai_active = 1;
if ($user_id) {
    $aiStatusRes = $conn->query("SELECT is_ai_active FROM chat_ai_status WHERE user_id = '" . $conn->real_escape_string($user_id) . "'");
    if ($aiStatusRes && $row = $aiStatusRes->fetch_assoc()) {
        $is_ai_active = intval($row['is_ai_active']);
    }
}

$response = '';

// If admin takeover, block AI response
if ($is_ai_active !== 1) {
    // Log user message only, no AI response
    if ($user_id && $message) {
        $logUserStmt = $conn->prepare("INSERT INTO chatbot_logs (user_id, sender, message, is_read, created_at) VALUES (?, 'user', ?, 0, NOW())");
        if ($logUserStmt) {
            $logUserStmt->bind_param("ss", $user_id, $message);
            $logUserStmt->execute();
            $logUserStmt->close();
        }
    }
    // Only send the admin takeover notice once per admin takeover event (using chat_ai_status.updated_at)
    $alreadyNotified = false;
    $takeoverTime = null;
    if ($user_id) {
        $takeoverRes = $conn->query("SELECT updated_at FROM chat_ai_status WHERE user_id = '" . $conn->real_escape_string($user_id) . "' AND is_ai_active = 0");
        if ($takeoverRes && $row = $takeoverRes->fetch_assoc()) {
            $takeoverTime = $row['updated_at'];
        }
        if ($takeoverTime) {
            $checkNotice = $conn->prepare("SELECT id FROM chatbot_logs WHERE user_id = ? AND sender = 'ai' AND message = '(Admin is currently handling your chat)' AND created_at >= ? LIMIT 1");
            $checkNotice->bind_param("ss", $user_id, $takeoverTime);
            $checkNotice->execute();
            $checkNotice->store_result();
            if ($checkNotice->num_rows > 0) {
                $alreadyNotified = true;
            }
            $checkNotice->close();
        }
    }
    if (!$alreadyNotified && $user_id) {
        $logAIStmt = $conn->prepare("INSERT INTO chatbot_logs (user_id, sender, message, created_at) VALUES (?, 'ai', ?, NOW())");
        if ($logAIStmt) {
            $adminMsg = '(Admin is currently handling your chat)';
            $logAIStmt->bind_param("ss", $user_id, $adminMsg);
            $logAIStmt->execute();
            $logAIStmt->close();
        }
        echo json_encode(["response" => "(Admin is currently handling your chat)"]);
    } else {
        echo json_encode(["response" => ""]);
    }
    exit;
}

// If quick button or message is about reservation instructions
if (stripos($message, 'how to reserve') !== false) {
    $response = "To reserve a parking slot, please follow these steps:<br>"
        . "1. Enter your User ID.<br>"
        . "2. Enter the Slot ID you wish to reserve.<br>"
        . "3. Select the date you want to reserve.<br>"
        . "4. Enter the start time and end time for your reservation.<br>"
        . "5. Click the Reserve Now button to complete your reservation.<br><br>"
        . "Please ensure all details are correct before submitting. Thank you for using SmartPark!";
}
// If quick button or message is about available slots for today
else if (stripos($message, 'check available slots') !== false || stripos($message, 'available slots') !== false) {
    $result = $conn->query("SELECT slot_number FROM parking_slots WHERE status = 'available'");
    $slots = [];
    while ($row = $result->fetch_assoc()) {
        $slots[] = $row['slot_number'];
    }
    if (count($slots) > 0) {
        $response = "Great news! The following slots are available today ($date):<br>" . implode(', ', $slots) . ".<br>If you want to reserve a slot, just let me know or click the Reserve Now button below.";
    } else {
        $response = "I'm sorry, but there are no available slots today ($date). Would you like to check another date or need help with something else?";
    }
}
// If message contains a date in natural language (e.g. "Available slot sa January 7")
else if (preg_match('/available.*slot[s]?\s*sa\s*([a-zA-Z]+\s*\d{1,2}(,?\s*\d{4})?)/i', $message, $matches)) {
    $dateStr = trim($matches[1]);
    // If year is missing, use current year
    if (!preg_match('/\d{4}/', $dateStr)) {
        $dateStr .= ' ' . date('Y');
    }
    $dt = date_create($dateStr);
    if ($dt) {
        $queryDate = $dt->format('Y-m-d');
        $result = $conn->query("SELECT id, slot_number FROM parking_slots");
        $slots = [];
        while ($row = $result->fetch_assoc()) {
            $slots[] = $row;
        }
        $statusMsg = "Here's the status of all slots for $queryDate:<br>";
        foreach ($slots as $slot) {
            $slotId = $slot['id'];
            $slotNum = $slot['slot_number'];
            // Check all reservations for this slot and date
            $res = $conn->prepare("SELECT status, start_time, end_time FROM reservation WHERE slot_id = ? AND reservation_date = ?");
            $res->bind_param("is", $slotId, $queryDate);
            $res->execute();
            $res->bind_result($resStatus, $startTime, $endTime);
            $reservations = [];
            while ($res->fetch()) {
                $statusLower = strtolower($resStatus);
                if ($statusLower === "reserved" || $statusLower === "occupied") {
                    $reservations[] = [
                        'status' => ucfirst($resStatus),
                        'start' => $startTime,
                        'end' => $endTime
                    ];
                }
            }
            $res->close();
            if (count($reservations) > 0) {
                foreach ($reservations as $r) {
                    // Convert to 12-hour format with AM/PM
                    $start12 = date('g:i a', strtotime($r['start']));
                    $end12 = date('g:i a', strtotime($r['end']));
                    $statusMsg .= "Slot $slotNum: {$r['status']} ($start12 - $end12)<br>";
                }
            } else {
                $statusMsg .= "Slot $slotNum: Available<br>";
            }
        }
        $response = $statusMsg . "<br>If you want to reserve a slot for this date, just let me know!";
    } else {
        $response = "Hindi ko maintindihan ang petsa. Pakigamit ang format na 'Available slot sa January 7' o 'Available slot sa 2026-01-10'.";
    }
}
else {
    $response = "You can ask me about available slots today or on any date. For example, try asking: 'Available slots sa January 10' or 'Available slots sa 2026-01-10'. I'm here to help you with your parking needs!";
}


// Log user message
if ($user_id && $message) {
    $logUserStmt = $conn->prepare("INSERT INTO chatbot_logs (user_id, sender, message, created_at) VALUES (?, 'user', ?, NOW())");
    if ($logUserStmt) {
        $logUserStmt->bind_param("ss", $user_id, $message);
        $logUserStmt->execute();
        $logUserStmt->close();
    }
}
// Log AI response
if ($user_id && $response) {
    $logAIStmt = $conn->prepare("INSERT INTO chatbot_logs (user_id, sender, message, created_at) VALUES (?, 'ai', ?, NOW())");
    if ($logAIStmt) {
        $logAIStmt->bind_param("ss", $user_id, $response);
        $logAIStmt->execute();
        $logAIStmt->close();
    }
}
echo json_encode(["response" => $response]);
