<?php
include 'db.php';
header('Content-Type: application/json');

$reservation_id = isset($_POST['reservation_id']) ? intval($_POST['reservation_id']) : 0;
if (!$reservation_id) {
    echo json_encode(['success' => false, 'error' => 'Missing reservation_id']);
    exit;
}

// Approve booking: status_updated = 'reserved', status = 'approved', HUWAG galawin ang slot status
$stmt = $conn->prepare("UPDATE reservation SET status_updated = 'reserved', status = 'approved' WHERE id = ? AND status = 'reserved'");
$stmt->bind_param('i', $reservation_id);
if ($stmt->execute() && $stmt->affected_rows > 0) {
    echo json_encode(['success' => true]);
} else {
    echo json_encode(['success' => false, 'error' => 'Booking not found or already approved.']);
}
?>
