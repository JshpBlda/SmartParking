<?php
// Script para magdagdag ng 'Motorcycle' sa parking_areas kung wala pa
include 'php/db.php';
$name = 'Motorcycle';
$res = $conn->query("SELECT * FROM parking_areas WHERE name='$name'");
if ($res && $res->num_rows == 0) {
    $conn->query("INSERT INTO parking_areas (name) VALUES ('$name')");
    echo "Tagumpay: Nadagdag ang 'Motorcycle' sa parking_areas.";
} else {
    echo "Paunawa: Naka-lista na ang 'Motorcycle' sa parking_areas.";
}
?>
