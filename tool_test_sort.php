<?php
// tool_test_sort.php
require_once 'config/database.php';
session_start();
// Mock session for testing
$_SESSION['user_id'] = 1; // Assuming employer ID 1 exists
$_SESSION['role'] = 'employer';

function fetchApps($sort)
{
    global $db;
    $_GET['sort'] = $sort;
    ob_start();
    include 'api/employer/applications.php';
    $output = ob_get_clean();
    return json_decode($output, true)['data'];
}

echo "Testing Sort Options...\n";

// 1. Rating High
$data = fetchApps('rating_high');
$first = $data[0]['rating'];
$last = end($data)['rating'];
echo "Rating High: First=$first, Last=$last -> " . ($first >= $last ? "PASS" : "FAIL") . "\n";

// 2. Rating Low
$data = fetchApps('rating_low');
$first = $data[0]['rating'];
$last = end($data)['rating'];
echo "Rating Low: First=$first, Last=$last -> " . ($first <= $last ? "PASS" : "FAIL") . "\n";

// 3. Salary High
$data = fetchApps('salary_high');
$first = $data[0]['salary'];
$last = end($data)['salary'];
echo "Salary High: First=$first, Last=$last\n";

?>