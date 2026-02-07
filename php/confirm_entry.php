<?php
// confirm_entry.php
include 'db.php';
$reservation_id = isset($_GET['reservation_id']) ? intval($_GET['reservation_id']) : 0;
if (!$reservation_id) {
    echo "Invalid reservation ID.";
    exit;
}
$res = $conn->query("SELECT r.*, p.slot_number FROM reservation r JOIN parking_slots p ON r.slot_id = p.id WHERE r.id = $reservation_id");
if ($res->num_rows === 0) {
    echo "Reservation not found.";
    exit;
}
$row = $res->fetch_assoc();
// Set timezone for real-time arrival
date_default_timezone_set('Asia/Manila');


// Update status only if reservation is for today
$today = date('Y-m-d');
if ($row['reservation_date'] === $today) {
    $conn->query("UPDATE parking_slots SET status='occupied' WHERE id = " . intval($row['slot_id']));
    $conn->query("UPDATE reservation SET status_updated = status, status='occupied' WHERE id = " . intval($reservation_id));
}

// Get real-time arrival
$arrival_dt = time();
$arrival_date = date('F d, Y', $arrival_dt);
$arrival_time = date('h:i A', $arrival_dt);


echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '<title>Entry Confirmation</title>';
echo '<style>
body {
    background-color: #F5F5F5;
    color: #333333;
    font-family: Arial, sans-serif;
    margin: 0;
    padding: 0;
}
.confirm-box {
    background: white;
    max-width: 400px;
    margin: 60px auto;
    padding: 32px 24px;
    border-radius: 12px;
    box-shadow: 0 0 12px rgba(0,0,0,0.12);
    text-align: center;
}
h2 {
    color: #002D62;
    margin-bottom: 18px;
}
.label {
    color: #008080;
    font-weight: bold;
}
.value {
    color: #002D62;
    font-size: 1.2em;
    font-weight: bold;
}
.status {
    margin-top: 18px;
    color: #008080;
    font-size: 1.1em;
    font-weight: bold;
}
</style></head><body>';
echo '<div class="confirm-box">';
echo '<h2>Entry Confirmation</h2>';
echo '<p class="label">User ID:</p><div class="value">' . htmlspecialchars($row['user_id']) . '</div>';
echo '<p class="label">Slot:</p><div class="value">' . htmlspecialchars($row['slot_number']) . '</div>';

// Format date and time
$dt = strtotime($row['reservation_date']);
$date = date('F d, Y', $dt);
$start_time = date('h:i A', strtotime($row['start_time']));
$end_time = date('h:i A', strtotime($row['end_time']));
echo '<p class="label">Date Reserved:</p><div class="value">' . $date . '</div>';
echo '<p class="label">Time Reserved:</p><div class="value">' . $start_time . ' - ' . $end_time . '</div>';
// Real-time arrival
echo '<p class="label">Date Arrived:</p><div class="value">' . $arrival_date . '</div>';
echo '<p class="label">Time Arrived:</p><div class="value">' . $arrival_time . '</div>';
echo '<div class="status">Status updated to <b>occupied</b>.</div>';
echo '</div></body></html>';
