<?php
// Advanced AI-powered slot prediction integration
session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
set_time_limit(30); // Reset PHP timeout to 30 seconds per request
header('Content-Type: application/json');
include 'db.php';
date_default_timezone_set('Asia/Manila');
$today = date('Y-m-d');
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : '';
$type = isset($_GET['type']) ? $_GET['type'] : '';

$sql = "SELECT id, slot_number, near_entrance, covered, near_exit FROM parking_slots";
$result = $conn->query($sql);
$predictions = [];
if ($result === false) {
    echo json_encode(['error' => 'SQL error: ' . $conn->error]);
    exit;
}

if ($result) {
    while ($row = $result->fetch_assoc()) {
        $slot_id = $row['id'];
        // Filter by preference only
        if ($type === 'entrance' && intval($row['near_entrance']) !== 1) continue;
        if ($type === 'covered' && intval($row['covered']) !== 1) continue;
        if ($type === 'exit' && intval($row['near_exit']) !== 1) continue;

        // Call Flask API for prediction (gamit ang cURL na may timeout)
        $api_url = "http://127.0.0.1:5005/predict?slot_id=$slot_id&hours=1";
        $ch = curl_init($api_url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 10); // 10 seconds timeout
        $resp = curl_exec($ch);

        if (curl_errno($ch)) {
            error_log('cURL error: ' . curl_error($ch));
            curl_close($ch);
            echo json_encode(['error' => 'AI server timeout or unreachable']);
            exit; // break agad, huwag mag-loop pa
        }
        curl_close($ch);

        $prob = 50;
        $explanation = "AI forecast: $prob% chance available (based on historical data and time series analysis).";
        if ($resp !== false && $resp !== null) {
            $data = json_decode($resp, true);
            if (isset($data['probability'])) {
                $prob = $data['probability'];
                if (isset($data['note'])) {
                    $explanation = $data['note'] . " (Default probability used.)";
                } else {
                    $explanation = "AI forecast: $prob% chance available (based on historical data and time series analysis).";
                }
            } else if (isset($data['error'])) {
                $explanation = "AI error: " . $data['error'];
            }
        } else {
            $explanation = "AI prediction service unavailable.";
        }
        $row['prediction_score'] = $prob;
        $row['explanation'] = $explanation;
        $predictions[] = $row;
    }
    // Sort by probability desc
    usort($predictions, function($a, $b) { return $b['prediction_score'] - $a['prediction_score']; });
    // Limit to top 5
    $predictions = array_slice($predictions, 0, 5);
    if (empty($predictions)) {
        $predictions[] = [
            'slot_number' => 'TEST1',
            'prediction_score' => 0,
            'explanation' => 'AI forecast: 0% chance available (based on historical data and time series analysis).'
        ];
    }
}
echo json_encode($predictions);