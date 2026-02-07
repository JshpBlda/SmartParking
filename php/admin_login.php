<?php
// php/admin_login.php
session_start();
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_user_id = trim($_POST['admin_user_id']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Query for admin user by admin_user_id and username (use admin_login table)
    $stmt = $conn->prepare("SELECT * FROM admin_login WHERE admin_user_id = ? AND username = ? LIMIT 1");
    $stmt->bind_param("ss", $admin_user_id, $username);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        if (password_verify($password, $row['password'])) {
              $_SESSION['admin_logged_in'] = true;
              $_SESSION['admin_username'] = $row['username'];
              $_SESSION['admin_user_id'] = $row['admin_user_id'];
              $_SESSION['admin_full_name'] = $row['full_name'] ?? '';
              $_SESSION['role'] = $row['role'] ?? 'admin'; // Add role to session
              $_SESSION['is_admin'] = ($row['role'] ?? 'admin') === 'admin';
              $_SESSION['admin_id'] = $row['id']; // Set primary key for password change
              $_SESSION['user_id'] = $row['admin_user_id']; // Use admin_user_id for compatibility
            header('Location: ../admin_dashboard.php');
            exit();
        }
    }
    // Login failed
    header('Location: ../admin_login.php?error=1');
    exit();
}
?>
