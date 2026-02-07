<?php
include 'db.php';
$sql = "ALTER TABLE reservation ADD COLUMN status_updated VARCHAR(32) DEFAULT NULL";
if ($conn->query($sql) === TRUE) {
    echo "Column status_updated added successfully.";
} else {
    echo "Error adding column: " . $conn->error;
}
?>