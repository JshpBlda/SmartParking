<?php
session_start();
header('Content-Type: text/html; charset=utf-8');
echo '<h2>SESSION DEBUG</h2>';
echo '<pre>';
print_r($_SESSION);
echo "\n--- COOKIES ---\n";
print_r($_COOKIE);
echo '</pre>';
?>
