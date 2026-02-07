<?php
// debug_log_viewer.php
// Simple viewer for the latest Apache/PHP error log (for XAMPP)

// Path to your XAMPP/Apache error log (adjust if needed)
$log_path = 'C:/xampp/apache/logs/error.log';
if (!file_exists($log_path)) {
    echo '<b style="color:red">Error log file not found:</b> ' . htmlspecialchars($log_path);
    exit;
}

$lines = file($log_path);
$lines_to_show = 100; // Show last 100 lines
$last_lines = array_slice($lines, -$lines_to_show);

header('Content-Type: text/html; charset=utf-8');
echo '<h2>Latest PHP/Apache Error Log (last ' . $lines_to_show . ' lines)</h2>';
echo '<pre style="background:#222;color:#eee;padding:16px;border-radius:8px;max-width:900px;overflow:auto;font-size:1em;">';
echo htmlspecialchars(implode('', $last_lines));
echo '</pre>';
?>
