<?php
include 'db.php';

// Sample reservation data
$sample = [
    ['2026-01-07', '08:00:00', 'active'],
    ['2026-01-07', '09:00:00', 'active'],
    ['2026-01-08', '10:00:00', 'active'],
    ['2026-01-08', '11:00:00', 'active'],
    ['2025-11-15', '08:00:00', 'active'],
    ['2025-12-10', '09:00:00', 'active'],
    ['2025-12-20', '10:00:00', 'active'],
    ['2025-12-25', '11:00:00', 'active'],
    ['2025-02-05', '08:00:00', 'active'],
    ['2025-03-10', '09:00:00', 'active'],
    ['2025-04-15', '10:00:00', 'active'],
    ['2025-05-20', '11:00:00', 'active'],
    ['2025-06-25', '12:00:00', 'active'],
];

$success = 0;
foreach ($sample as $row) {
    $sql = "INSERT INTO reservation (reservation_date, start_time, status) VALUES (?, ?, ?)";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param('sss', $row[0], $row[1], $row[2]);
    if ($stmt->execute()) $success++;
    $stmt->close();
}

if ($success > 0) {
    echo "<h2 style='color:green;'>Sample data inserted: $success rows.</h2>";
    echo "<a href='../admin_dashboard.php'>Back to Dashboard</a>";
} else {
    echo "<h2 style='color:red;'>Walang na-insert na data.</h2>";
}
?>
