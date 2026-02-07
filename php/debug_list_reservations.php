<?php
include 'db.php';
header('Content-Type: text/plain');

$date = isset($_GET['date']) ? $_GET['date'] : '';
$sql = $date ? "SELECT * FROM reservation WHERE reservation_date = '" . $conn->real_escape_string($date) . "'" : "SELECT * FROM reservation ORDER BY reservation_date DESC LIMIT 20";
$res = $conn->query($sql);
if (!$res) {
    echo "Query error: " . $conn->error;
    exit;
}
if ($res->num_rows === 0) {
    echo "No reservation found for date: $date\n";
    exit;
}
while ($row = $res->fetch_assoc()) {
    print_r($row);
    echo "\n---------------------\n";
}
?>
