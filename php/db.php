<?php
$host = 'localhost';    // Database host
$user = 'root';         // MySQL username
$password = '';         // MySQL password
$dbname = 'smartpark';   // Database name

// Create a connection
$conn = new mysqli($host, $user, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}