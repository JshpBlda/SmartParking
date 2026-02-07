<?php
include 'db.php';
header('Content-Type: application/json');
$areas = $conn->query("SELECT * FROM parking_areas")->fetch_all(MYSQLI_ASSOC);
echo json_encode($areas);