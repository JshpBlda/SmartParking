<?php

// Debug: Show all errors
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Logging function
function log_qr($msg) {
    $logfile = __DIR__ . '/qr_debug.log';
    file_put_contents($logfile, date('Y-m-d H:i:s') . ' ' . $msg . "\n", FILE_APPEND);
}

// Prevent whitespace before image output
if (ob_get_level()) ob_end_clean();

// Check for accidental output before headers
if (headers_sent($file, $line)) {
    log_qr("[ERROR] Headers already sent at $file:$line");
    echo 'Headers already sent. Cannot output image.';
    exit;
}

require_once __DIR__ . '/phpqrcode/qrlib.php';

// Get data from query string
$data = isset($_GET['data']) ? $_GET['data'] : '';
log_qr('Requested data: ' . $data);

if (empty($data)) {
    log_qr('No data provided.');
    header('Content-Type: text/plain');
    echo 'No data provided.';
    exit;
}

// Set content type to PNG image
header('Content-Type: image/png');
log_qr('Generating QR with data: ' . $data);

// Optional: Set error correction level and size
$errorCorrectionLevel = 'L'; // L, M, Q, H
$matrixPointSize = 6; // 1-10

// Output QR code image directly
try {
    QRcode::png($data, false, $errorCorrectionLevel, $matrixPointSize, 2);
    log_qr('QR code generated successfully.');
} catch (Exception $e) {
    log_qr('Error: ' . $e->getMessage());
    header('Content-Type: text/plain');
    echo 'QR code generation error: ' . $e->getMessage();
}
exit;
