<?php
include 'db.php';
header('Content-Type: application/json');
// Delete all cancelled reservations
$res = $conn->query("DELETE FROM reservation WHERE status = 'cancelled'");
if ($res) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["error" => $conn->error]);
}
?>
