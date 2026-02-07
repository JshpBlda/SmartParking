<?php
// auto_cancel_reservation.php
// Script para mag-auto-cancel ng reservation na lampas na ng 10 minutes sa start_time at hindi pa occupied/checked-in
include 'db.php';
date_default_timezone_set('Asia/Manila');
$now = new DateTime();
$today = $now->format('Y-m-d');

// Hanapin lahat ng reservation na "reserved" ngayong araw, hindi pa checked-in, hindi pa cancelled, hindi pa occupied
$sql = "SELECT id, user_id, reservation_date, start_time, status FROM reservation WHERE status = 'reserved' AND reservation_date = ? AND checked_in_at IS NULL AND auto_cancelled_at IS NULL";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $today);
$stmt->execute();
$res = $stmt->get_result();

while ($row = $res->fetch_assoc()) {
    $reservation_id = $row['id'];
    $user_id = $row['user_id'];
    $start_time = $row['start_time'];
    $reservation_date = $row['reservation_date'];

    // Compute time difference
    $start_dt = DateTime::createFromFormat('Y-m-d H:i:s', $reservation_date . ' ' . $start_time);
    if (!$start_dt) {
        $start_dt = DateTime::createFromFormat('Y-m-d H:i', $reservation_date . ' ' . $start_time);
    }
    if (!$start_dt) {
        echo "[DEBUG] Invalid start_dt for reservation $reservation_id ($reservation_date $start_time)\n";
        continue;
    }
    $diff = $now->getTimestamp() - $start_dt->getTimestamp();
    echo "[DEBUG] Reservation $reservation_id, user $user_id, start: $reservation_date $start_time, now: ".$now->format('Y-m-d H:i:s').", diff: $diff seconds\n";

    // Kung 10 minutes or more na lampas sa start_time
    if ($diff >= 600) {
        // Auto-cancel reservation
        $update = $conn->prepare("UPDATE reservation SET status_updated = status, status = 'cancelled', auto_cancelled_at = NOW() WHERE id = ?");
        $update->bind_param('i', $reservation_id);
        $update->execute();
        if ($update->affected_rows > 0) {
            // Optional: maglagay ng notification
            $msg = "Your parking reservation (ID: $reservation_id) has been auto-cancelled because you did not arrive within 10 minutes of your reserved time.";
            $notif = $conn->prepare("INSERT INTO notifications (user_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())");
            $notif->bind_param('ss', $user_id, $msg);
            $notif->execute();
            echo "[DEBUG] Reservation $reservation_id auto-cancelled.\n";
        } else {
            echo "[DEBUG] Reservation $reservation_id NOT auto-cancelled (maybe already cancelled or occupied).\n";
        }
    }
}
$stmt->close();
$conn->close();
echo "Done.";
