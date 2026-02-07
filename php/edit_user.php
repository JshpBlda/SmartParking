<?php
// php/edit_user.php
header('Content-Type: application/json');
require_once 'db.php';

if (!isset($_POST['id'])) {
    echo json_encode(['success' => false, 'message' => 'Missing user ID.']);
    exit;
}
$id = intval($_POST['id']);
$admin_user_id = $_POST['admin_user_id'] ?? '';
$username = $_POST['username'] ?? '';
$full_name = $_POST['full_name'] ?? '';
$email = $_POST['email'] ?? '';
$phone_number = $_POST['phone_number'] ?? '';
$role = $_POST['role'] ?? 'user';
$account_status = $_POST['account_status'] ?? 'Active';

$sql = "UPDATE admin_login SET admin_user_id=?, username=?, full_name=?, email=?, phone_number=?, role=?, account_status=? WHERE id=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param('sssssssi', $admin_user_id, $username, $full_name, $email, $phone_number, $role, $account_status, $id);
if ($stmt->execute()) {
    // If the updated user is the current admin, update session username
    session_start();
    if (isset($_SESSION['admin_id']) && $_SESSION['admin_id'] == $id) {
        $_SESSION['admin_username'] = $username;
    }
    echo json_encode(['success' => true, 'message' => 'User updated successfully.']);
} else {
    echo json_encode(['success' => false, 'message' => 'Failed to update user.']);
}
$stmt->close();
$conn->close();
?>
