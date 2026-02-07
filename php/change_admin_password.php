<?php
session_start();
header('Content-Type: application/json');
// DEBUG LOGGING
$log_file = __DIR__ . '/change_admin_password.log';
$log_data = [
    'date' => date('Y-m-d H:i:s'),
    'session' => $_SESSION,
    'post' => $_POST
];
file_put_contents($log_file, print_r($log_data, true) . "\n", FILE_APPEND);

if (!isset($_SESSION['admin_logged_in']) || !isset($_SESSION['admin_id'])) {
    echo json_encode(['success' => false, 'message' => 'Not authenticated.']);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
    exit();
}

require_once 'db.php';

$admin_id = $_SESSION['admin_id'];
$current_password = $_POST['current_password'] ?? '';
$new_password = $_POST['new_password'] ?? '';
$confirm_password = $_POST['confirm_password'] ?? '';

if (empty($current_password) || empty($new_password) || empty($confirm_password)) {
    echo json_encode(['success' => false, 'message' => 'All fields are required.']);
    exit();
}

if ($new_password !== $confirm_password) {
    echo json_encode(['success' => false, 'message' => 'New passwords do not match.']);
    exit();
}


// Get current password hash and additional info from DB
    $stmt = $conn->prepare('SELECT password, username, admin_user_id FROM admin_login WHERE id = ? LIMIT 1');
    $stmt->bind_param('i', $admin_id);
    $stmt->execute();
    $stmt->bind_result($hashed_password, $username, $admin_user_id);
    if (!$stmt->fetch()) {
        echo json_encode(['success' => false, 'message' => 'Admin not found.']);
        exit();
    }
    $stmt->close();

if (!password_verify($current_password, $hashed_password)) {
    echo json_encode(['success' => false, 'message' => 'Current password is incorrect.']);
    exit();
}

$new_hashed = password_hash($new_password, PASSWORD_DEFAULT);

    $update = $conn->prepare('UPDATE admin_login SET password = ? WHERE id = ?');
    $update->bind_param('si', $new_hashed, $admin_id);
    if ($update->execute()) {
        echo json_encode([
            'success' => true,
            'message' => 'Password updated successfully.',
            'username' => $username,
            'admin_user_id' => $admin_user_id
        ]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Failed to update password.']);
    }
    $update->close();
    $conn->close();
