<?php
date_default_timezone_set('Asia/Manila');
// confirm_exit.php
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



// Update status only if reservation is for today
$today = date('Y-m-d');
if ($row['reservation_date'] === $today) {
    $conn->query("UPDATE parking_slots SET status='available' WHERE id = " . intval($row['slot_id']));
    $conn->query("UPDATE reservation SET status_updated = status, status='exited' WHERE id = " . intval($reservation_id));
    $affected = $conn->affected_rows;
}

// Get exit time
$exit_dt = time();
$exit_date = date('F d, Y', $exit_dt);
$exit_time = date('h:i A', $exit_dt);

echo '<!DOCTYPE html><html lang="en"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">';
echo '<title>Exit Confirmation</title>';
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
echo '<h2>Exit Confirmation</h2>';
echo '<p class="label">User ID:</p><div class="value">' . htmlspecialchars($row['user_id']) . '</div>';
echo '<p class="label">Slot:</p><div class="value">' . htmlspecialchars($row['slot_number']) . '</div>';

// Format reservation date and time
$dt = strtotime($row['reservation_date']);
$date = date('F d, Y', $dt);
$start_time = date('h:i A', strtotime($row['start_time']));
$end_time = date('h:i A', strtotime($row['end_time']));
echo '<p class="label">Date Reserved:</p><div class="value">' . $date . '</div>';
echo '<p class="label">Time Reserved:</p><div class="value">' . $start_time . ' - ' . $end_time . '</div>';


// Exit time
echo '<p class="label">Date Exited:</p><div class="value">' . $exit_date . '</div>';
echo '<p class="label">Time Exited:</p><div class="value">' . $exit_time . '</div>';

// Compute extra charge if overtime
$endDateTime = DateTime::createFromFormat('Y-m-d H:i:s', $row['reservation_date'] . ' ' . $row['end_time']);
if (!$endDateTime) {
    $endDateTime = DateTime::createFromFormat('Y-m-d H:i', $row['reservation_date'] . ' ' . $row['end_time']);
}
$now = new DateTime();
$extra_charge = 0;
if ($endDateTime && $now > $endDateTime) {
    $interval = $now->getTimestamp() - $endDateTime->getTimestamp();
    $minutes = ceil($interval / 60);
    $overtime_blocks = ceil($minutes / 30);
    $extra_charge = $overtime_blocks * 10;
}
if ($extra_charge > 0) {
    echo '<p class="label">Extra Charge:</p><div class="value" style="color:#d32f2f;">₱' . $extra_charge . '</div>';
}

echo '<div class="status">Status updated to <b>available</b>.</div>';
echo '</div></body></html>';
