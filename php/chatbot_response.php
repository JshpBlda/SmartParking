// Debug logging for troubleshooting
file_put_contents('chatbot_debug.log', "User: [$userMessageLower]\n", FILE_APPEND);


<?php
header("Content-Type: application/json");
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
echo json_encode(["debug" => "PHP file loaded!"]);
// Uncomment the next line to stop execution after debug
// exit;
include_once 'db.php';
if (!isset($conn) || !$conn) {
    echo json_encode(["error" => "Database connection failed."]);
    exit;
}
session_start();


// Get user message
if (!isset($_GET["message"])) {
    echo json_encode(["response" => "I didn't receive any message. Please try again."]);
    exit;
}
$userMessage = trim($_GET["message"]);
$userMessageLower = strtolower($userMessage);

// Check AI status for this user
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
$is_ai_active = 1;
if ($user_id) {
    $aiStatusRes = $conn->query("SELECT is_ai_active FROM chat_ai_status WHERE user_id = '" . $conn->real_escape_string($user_id) . "'");
    if ($aiStatusRes && $row = $aiStatusRes->fetch_assoc()) {
        $is_ai_active = intval($row['is_ai_active']);
    }
}

if ($is_ai_active !== 1) {
    // Log user message only, no AI response
    $logUserStmt = $conn->prepare("INSERT INTO chatbot_logs (user_id, sender, message, created_at) VALUES (?, 'user', ?, NOW())");
    if ($logUserStmt = $conn->prepare("INSERT INTO chatbot_logs (user_id, sender, message, is_read, created_at) VALUES (?, 'user', ?, 0, NOW())")) {
        $logUserStmt->bind_param("ss", $user_id, $userMessage);
        $logUserStmt->execute();
        $logUserStmt->close();
    }
    // Log admin takeover info as AI message (optional, for clarity)
    $logAIStmt = $conn->prepare("INSERT INTO chatbot_logs (user_id, sender, message, created_at) VALUES (?, 'ai', ?, NOW())");
    if ($logAIStmt) {
        $adminMsg = '(Admin is currently handling your chat)';
        $logAIStmt->bind_param("ss", $user_id, $adminMsg);
        $logAIStmt->execute();
        $logAIStmt->close();
    }
    echo json_encode(["response" => "(Admin is currently handling your chat)"]);
    exit;
}

$botResponse = "";
// Error message holder
$errorMsg = "";

// 1. Try to find an exact or partial match in chatbot_knowledge
$stmt = $conn->prepare("SELECT answer FROM chatbot_knowledge WHERE LOWER(question) = ? LIMIT 1");
if (!$stmt) {
    $errorMsg = "Prepare failed: " . $conn->error;
} else {
    $stmt->bind_param("s", $userMessageLower);
    $stmt->execute();
        $stmt->bind_result($answer);
        if ($stmt->fetch()) {
            $botResponse = $answer;
            $stmt->close();
        } else {
            $stmt->close();
            // Try partial/contains match
            $like = "%" . $userMessageLower . "%";
            $stmt2 = $conn->prepare("SELECT answer FROM chatbot_knowledge WHERE LOWER(TRIM(question)) LIKE ? LIMIT 1");
            if (!$stmt2) {
                $errorMsg = "Prepare failed: " . $conn->error;
            } else {
                $stmt2->bind_param("s", $like);
                $stmt2->execute();
                $stmt2->bind_result($partialAnswer);
                if ($stmt2->fetch()) {
                    $botResponse = $partialAnswer;
                    $stmt2->close();
                } else {
                    $stmt2->close();
                    // 2. Special dynamic answer for available slots
                    if (in_array($userMessageLower, ["available slots", "check available slots", "how many slots", "slot count"])) {
                        $result = $conn->query("SELECT slot_number FROM parking_slots WHERE status = 'available'");
                        if (!$result) {
                            $errorMsg = "Query failed: " . $conn->error;
                        } else {
                            $slots = [];
                            while ($row = $result->fetch_assoc()) {
                                $slots[] = $row['slot_number'];
                            }
                            if (count($slots) > 0) {
                                $botResponse = "Available slots: " . implode(', ', $slots);
                            } else {
                                $botResponse = "Walang available na slot sa ngayon.";
                            }
                        }
                    } else if (
                        preg_match('/available ba ang slot\s*([A-Za-z0-9]+)\s*sa\s*(\d{4}-\d{2}-\d{2})\s*\??/i', $userMessage, $matches) ||
                        preg_match('/available ba ang slot\s*([A-Za-z0-9]+)\s*sa\s*([A-Za-z]+\s*\d{1,2},\s*\d{4})\s*\??/i', $userMessage, $matches) ||
                        preg_match('/slot\s*([A-Za-z0-9]+)\s*sa\s*(\d{4}-\d{2}-\d{2})\s*\??/i', $userMessage, $matches) ||
                        preg_match('/slot\s*([A-Za-z0-9]+)\s*sa\s*([A-Za-z]+\s*\d{1,2},\s*\d{4})\s*\??/i', $userMessage, $matches)
                    ) {
                        $slot_number = $matches[1];
                        $date = $matches[2];
                        // Normalize slot name: remove spaces for matching
                        $slot_number_normalized = strtolower(str_replace(' ', '', trim($slot_number)));
                        // Try to parse date if not in Y-m-d
                        if (!preg_match('/\d{4}-\d{2}-\d{2}/', $date)) {
                            $dt = date_create($date);
                            if ($dt) $date = $dt->format('Y-m-d');
                        }
                        // Find slot id (case-insensitive, trimmed)
                        // Also normalize slot_number in DB for comparison
                        $slotStmt = $conn->prepare("SELECT id FROM parking_slots WHERE REPLACE(LOWER(TRIM(slot_number)), ' ', '') = ? LIMIT 1");
                        $slotStmt->bind_param("s", $slot_number_normalized);
                        $slotStmt->execute();
                        $slotStmt->bind_result($slot_id);
                        if ($slotStmt->fetch()) {
                            $slotStmt->close();
                            // Get all reservations for that slot and date
                            $resStmt = $conn->prepare("SELECT status, start_time, end_time FROM reservation WHERE slot_id = ? AND reservation_date = ? ORDER BY start_time ASC");
                            $resStmt->bind_param("is", $slot_id, $date);
                            $resStmt->execute();
                            $resStmt->bind_result($status, $start_time, $end_time);
                            $reservations = [];
                            while ($resStmt->fetch()) {
                                $reservations[] = [
                                    'status' => $status,
                                    'start_time' => $start_time,
                                    'end_time' => $end_time
                                ];
                            }
                            $resStmt->close();
                            $dateStr = date('F j, Y', strtotime($date));
                            if (empty($reservations)) {
                                $botResponse = "Available ang slot $slot_number sa araw ng $dateStr.";
                            } else {
                                $responses = [];
                                foreach ($reservations as $r) {
                                    $start12 = date('g:i a', strtotime($r['start_time']));
                                    $end12 = date('g:i a', strtotime($r['end_time']));
                                    if ($r['status'] === 'reserved') {
                                        $responses[] = "Ang slot $slot_number ay naka-Reserve sa $dateStr sa oras na $start12 hanggang $end12.";
                                    } else if ($r['status'] === 'occupied') {
                                        $responses[] = "Ang slot $slot_number sa $dateStr sa oras na $start12 hanggang $end12 ay Occupied.";
                                    } else {
                                        $responses[] = "Ang slot $slot_number ay $r[status] sa $dateStr sa oras na $start12 hanggang $end12.";
                                    }
                                }
                                $botResponse = implode(' ', $responses);
                            }
                        } else {
                            $slotStmt->close();
                            // Suggest all available slot names
                            $allSlotsResult = $conn->query("SELECT slot_number FROM parking_slots");
                            $allSlots = [];
                            while ($row = $allSlotsResult->fetch_assoc()) {
                                $allSlots[] = $row['slot_number'];
                            }
                            $slotList = implode(', ', $allSlots);
                            $botResponse = "Walang slot na $slot_number. Narito ang mga slot na pwede mong itanong: $slotList.";
                        }
                    } else {
                        // 4. Fallback: suggest all possible questions from chatbot_knowledge
                        $questions = [];
                        $qres = $conn->query("SELECT question FROM chatbot_knowledge");
                        while ($row = $qres->fetch_assoc()) {
                            $questions[] = $row['question'];
                        }
                        if (count($questions) > 0) {
                            $botResponse = "I'm sorry, I don't understand that. You can ask me about: <br>- " . implode('<br>- ', $questions); 
                        } else {
                            $botResponse = "I'm sorry, I don't understand that. Try asking about booking, prices, or available slots.";
                        }
                    }
                }
            }
        }


    // 4. Log the conversation to chatbot_logs
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
    // Log user message
    $logUserStmt = $conn->prepare("INSERT INTO chatbot_logs (user_id, sender, message, created_at) VALUES (?, 'user', ?, NOW())");
    if ($logUserStmt) {
        $logUserStmt->bind_param("ss", $user_id, $userMessage);
        $logUserStmt->execute();
        $logUserStmt->close();
    }
    // Log AI response
    $logAIStmt = $conn->prepare("INSERT INTO chatbot_logs (user_id, sender, message, created_at) VALUES (?, 'ai', ?, NOW())");
    if ($logAIStmt) {
        $logAIStmt->bind_param("ss", $user_id, $botResponse);
        $logAIStmt->execute();
        $logAIStmt->close();
    }
    if ($errorMsg !== "") {
        file_put_contents('chatbot_debug.log', $errorMsg . "\n", FILE_APPEND);
        echo json_encode(["response" => $errorMsg]);
    } else {
        file_put_contents('chatbot_debug.log', "Bot: [$botResponse]\n", FILE_APPEND);
        echo json_encode(["response" => $botResponse]);
    }
?>