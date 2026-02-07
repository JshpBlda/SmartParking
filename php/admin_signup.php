<?php
// php/admin_signup.php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $admin_user_id = trim($_POST['admin_user_id']);
    $full_name = trim($_POST['full_name']);
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];
    $role = $_POST['role'];

    if ($password !== $confirm_password) {
        header('Location: ../admin_signup.php?error=Passwords do not match');
        exit();
    }


    // Check if admin_user_id already exists in admin_login
    $stmt = $conn->prepare("SELECT id FROM admin_login WHERE admin_user_id = ?");
    $stmt->bind_param("s", $admin_user_id);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        header('Location: ../admin_signup.php?error=Admin User ID already exists');
        exit();
    }
    $stmt->close();

    // Check if username already exists in admin_login
    $stmt = $conn->prepare("SELECT id FROM admin_login WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $stmt->store_result();
    if ($stmt->num_rows > 0) {
        header('Location: ../admin_signup.php?error=Username already exists');
        exit();
    }
    $stmt->close();

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("INSERT INTO admin_login (admin_user_id, username, password, full_name, email) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $admin_user_id, $username, $hashed_password, $full_name, $email);
    if ($stmt->execute()) {
        header('Location: ../admin_signup.php?success=1');
        exit();
    } else {
        header('Location: ../admin_signup.php?error=Signup failed');
        exit();
    }
}
?>
