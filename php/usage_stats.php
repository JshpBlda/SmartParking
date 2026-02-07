<?php
include 'db.php';
header('Content-Type: application/json');
$type = isset($_GET['type']) ? $_GET['type'] : 'daily';

if ($type === 'daily') {
    // Show all 24 hours for today
    $labels = [];
    $values = [];
    for ($h = 0; $h < 24; $h++) {
        $label = str_pad($h, 2, '0', STR_PAD_LEFT) . ':00';
        $labels[] = $label;
        $q = $conn->query("SELECT COUNT(*) as cnt FROM reservation WHERE reservation_date = CURDATE() AND HOUR(start_time) = $h AND status != 'cancelled'");
        $row = $q->fetch_assoc();
        $values[] = (int)$row['cnt'];
    }
    echo json_encode(['labels' => $labels, 'values' => $values]);
    exit;
}
if ($type === 'weekly') {
    // Current week: Monday to Sunday
    $labels = [];
    $values = [];
    $monday = strtotime('monday this week');
    for ($i = 0; $i < 7; $i++) {
        $date = date('Y-m-d', strtotime("+$i day", $monday));
        $labels[] = $date;
        $q = $conn->query("SELECT COUNT(*) as cnt FROM reservation WHERE reservation_date = '$date' AND status != 'cancelled'");
        $row = $q->fetch_assoc();
        $values[] = (int)$row['cnt'];
    }
    echo json_encode(['labels' => $labels, 'values' => $values]);
    exit;
}
if ($type === 'monthly') {
    // Last 12 months
    $labels = [];
    $values = [];
    for ($m = 11; $m >= 0; $m--) {
        $month = date('Y-m', strtotime("-$m month"));
        $labels[] = $month;
        $q = $conn->query("SELECT COUNT(*) as cnt FROM reservation WHERE DATE_FORMAT(reservation_date, '%Y-%m') = '$month' AND status != 'cancelled'");
        $row = $q->fetch_assoc();
        $values[] = (int)$row['cnt'];
    }
    echo json_encode(['labels' => $labels, 'values' => $values]);
    exit;
}
echo json_encode(['labels' => [], 'values' => []]);
