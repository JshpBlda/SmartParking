<?php
// fetch_registered_users.php
require_once 'db.php';
header('Content-Type: application/json');


$result = $conn->query("SELECT id, fname, lname, username, email, user_id, password, is_pwd, pwd_proof FROM registration ORDER BY id DESC");
if (!$result) {
    echo json_encode([
        'error' => true,
        'message' => $conn->error
    ]);
    $conn->close();
    exit;
}
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
echo json_encode([
    'total' => count($users),
    'users' => $users
]);
$conn->close();
