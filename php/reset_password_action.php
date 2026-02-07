<?php
include('db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $token = $_POST['token'] ?? '';
    $password = $_POST['password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if (empty($token) || empty($password) || empty($confirm_password)) {
        header('Location: ../reset_password.php?token=' . urlencode($token) . '&error=empty');
        exit();
    }
    if ($password !== $confirm_password) {
        header('Location: ../reset_password.php?token=' . urlencode($token) . '&error=nomatch');
        exit();
    }
    // Check token validity
    $stmt = $conn->prepare('SELECT user_id, expires_at FROM password_resets WHERE token = ?');
    $stmt->bind_param('s', $token);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($row = $result->fetch_assoc()) {
        if (strtotime($row['expires_at']) < time()) {
            header('Location: ../reset_password.php?token=' . urlencode($token) . '&error=expired');
            exit();
        }
        $user_id = $row['user_id'];
        // Update password (hash for security)
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $up = $conn->prepare('UPDATE registration SET password = ? WHERE user_id = ?');
        $up->bind_param('si', $hashed, $user_id);
        $up->execute();
        // Delete token
        $del = $conn->prepare('DELETE FROM password_resets WHERE user_id = ?');
        $del->bind_param('i', $user_id);
        $del->execute();
        header('Location: ../index.html?reset=success');
        exit();
    } else {
        header('Location: ../reset_password.php?error=invalid');
        exit();
    }
} else {
    header('Location: ../index.html');
    exit();
}
