<?php
// php/fetch_users.php
header('Content-Type: application/json');
require_once 'db.php'; // make sure this file exists and has your DB connection

$sql = "SELECT id, admin_user_id, username, full_name, email, phone_number, account_status, date_registered, last_login, role FROM admin_login ORDER BY id DESC";
$result = $conn->query($sql);
$users = array();
if ($result && $result->num_rows > 0) {
    while($row = $result->fetch_assoc()) {
        $users[] = $row;
    }
}
echo json_encode($users);
$conn->close();
?>
