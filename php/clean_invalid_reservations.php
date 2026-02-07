<?php
// clean_invalid_reservations.php
// Script para tanggalin ang reservation na may maling date
include 'db.php';

$invalid_dates = [
    '0001-10-10',
    '0000-00-00',
    '',
    null
];
$deleted = 0;
foreach ($invalid_dates as $date) {
    $stmt = $conn->prepare("DELETE FROM reservation WHERE reservation_date = ?");
    $stmt->bind_param('s', $date);
    $stmt->execute();
    $deleted += $stmt->affected_rows;
}
echo "Natanggal ang $deleted reservation na may maling date.";
?>
