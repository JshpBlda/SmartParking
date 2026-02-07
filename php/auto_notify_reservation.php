<?php
// auto_notify_reservation.php
// Script para magpadala ng notification 5 minutes before auto-cancel
include 'db.php';
date_default_timezone_set('Asia/Manila');
$now = new DateTime();
$today = $now->format('Y-m-d');
$time_now = $now->format('H:i:s');

// Hanapin lahat ng reservation na "reserved" ngayong araw, hindi pa checked-in, hindi pa cancelled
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

    // Kung 5 minutes or more na lampas sa start_time pero less than 10 minutes
    if ($diff >= 300 && $diff < 600) {
        // Check kung may notification na for this reservation and user in last 10 minutes
        $notif_check = $conn->prepare("SELECT id FROM notifications WHERE user_id = ? AND message LIKE ? AND created_at >= DATE_SUB(NOW(), INTERVAL 10 MINUTE)");
        $like_msg = "%auto-cancel%reservation%$reservation_id%";
        $notif_check->bind_param('ss', $user_id, $like_msg);
        $notif_check->execute();
        $notif_check->store_result();
        if ($notif_check->num_rows == 0) {
            // Mag-insert ng notification
            $msg = "Reminder: You have 5 minutes left to arrive for your parking reservation (ID: $reservation_id) before it is auto-cancelled.";
            $notif = $conn->prepare("INSERT INTO notifications (user_id, message, is_read, created_at) VALUES (?, ?, 0, NOW())");
            $notif->bind_param('ss', $user_id, $msg);
            $notif->execute();
            echo "[DEBUG] Notification inserted for user $user_id, reservation $reservation_id\n";
        } else {
            echo "[DEBUG] Notification already exists for user $user_id, reservation $reservation_id\n";
        }
        $notif_check->close();
    }
}
$stmt->close();
$conn->close();
echo "Done.";
