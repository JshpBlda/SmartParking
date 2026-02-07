<?php
session_start();
include 'db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Not logged in.']);
    exit;
}
$user_id = $_SESSION['user_id'];

// Kunin ang pangalan ng user
$sql = "SELECT fname, is_pwd FROM registration WHERE user_id = ? LIMIT 1";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $user_id);
$stmt->execute();
$stmt->bind_result($fname, $is_pwd);
$stmt->fetch();
$stmt->close();

if ($fname !== null) {
    echo json_encode(['fname' => $fname, 'is_pwd' => $is_pwd]);
} else {
    echo json_encode(['fname' => null, 'is_pwd' => null]);
}
?>
