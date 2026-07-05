<?php
require_once __DIR__ . '/config/database.php';

// Simulate login for employee with ID 1 (Assuming one exists)
session_start();
$_SESSION['user_id'] = 1;
$_SESSION['role'] = 'employee';

// Capture output of the API
ob_start();
require __DIR__ . '/api/employee/my_applications.php';
$output = ob_get_clean();

$response = json_decode($output, true);

if ($response['success']) {
    echo "API Test Passed: Fetched " . count($response['data']) . " applications.\n";
    foreach ($response['data'] as $app) {
        echo "- Job: " . $app['job_title'] . " | Status: " . $app['status'] . "\n";
    }
} else {
    echo "API Test Failed: " . $response['message'] . "\n";
    if (isset($response['error'])) {
        echo "Error: " . $response['error'] . "\n";
    }
}
?>