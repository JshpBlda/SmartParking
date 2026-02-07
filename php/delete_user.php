<?php
// php/delete_user.php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing user ID.']);
    exit;
}
$id = intval($_POST['id']);
$sql = "DELETE FROM admin_login WHERE id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $id);
if ($stmt->execute()) {
    echo json_encode(['success' => true, 'message' => 'User deleted successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to delete user.']);
}
$stmt->close();
$conn->close();
?>
