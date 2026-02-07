<?php
// DEBUG: Show all errors for troubleshooting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
header('Content-Type: text/plain');

// Try to include db.php and catch any errors
try {
    include 'db.php';
    echo "db.php included successfully\n";
} catch (Exception $e) {
    echo "Error including db.php: " . $e->getMessage() . "\n";
}

// Test database connection
if (!isset($conn) || !$conn) {
    echo "Database connection not established.\n";
    exit;
}

// Test a simple query
$res = $conn->query("SELECT NOW() as now");
if ($res) {
    $row = $res->fetch_assoc();
    echo "Database time: " . $row['now'] . "\n";
} else {
    echo "Query failed: " . $conn->error . "\n";
}
?>
