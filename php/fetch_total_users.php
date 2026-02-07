<?php
// Fetch all registered users for TOTAL USERS section
require_once 'db.php';
header('Content-Type: application/json');

$result = $conn->query("SELECT * FROM registration ORDER BY created_at DESC");
$users = [];
while ($row = $result->fetch_assoc()) {
    $users[] = $row;
}
echo json_encode([
    'total' => count($users),
    'users' => $users
]);
$conn->close();
