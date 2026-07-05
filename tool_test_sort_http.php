<?php
// tool_test_sort_http.php

$loginUrl = 'http://localhost:8080/api/employer/login.php';
$appsUrl = 'http://localhost:8080/api/employer/applications.php';

// 1. Login
echo "1. Logging in...\n";
$data = json_encode(['email' => 'testwork@gmail.com', 'password' => 'testwork']);
$opts = [
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\n",
        'content' => $data,
        'ignore_errors' => true
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents($loginUrl, false, $context);
$headers = $http_response_header;

// Extract Cookie
$cookie = '';
foreach ($headers as $header) {
    if (stripos($header, 'Set-Cookie:') === 0) {
        $cookie = substr($header, 11);
        $cookie = explode(';', $cookie)[0];
        break;
    }
}
if (empty($cookie))
    die("Login failed: No cookie.\n");
echo "Login OK.\n";

function fetchApps($sort, $cookie, $url)
{
    $opts = [
        'http' => [
            'method' => 'GET',
            'header' => "Cookie: $cookie\r\n",
            'ignore_errors' => true
        ]
    ];
    $context = stream_context_create($opts);
    $response = file_get_contents("$url?sort=$sort", false, $context);
    return json_decode($response, true);
}

// 2. Test Sorts
$tests = ['rating_high', 'rating_low', 'salary_high', 'salary_low'];

foreach ($tests as $sort) {
    echo "Testing $sort... ";
    $result = fetchApps($sort, $cookie, $appsUrl);

    if (!$result['success']) {
        echo "API Error: " . $result['message'] . "\n";
        continue;
    }

    $data = $result['data'];
    if (count($data) < 2) {
        echo "Not enough data to test sort (count=" . count($data) . ").\n";
        continue;
    }

    $first = $data[0];
    $last = end($data);

    if (strpos($sort, 'rating') !== false) {
        echo "First: {$first['rating']}, Last: {$last['rating']} -> ";
        if ($sort == 'rating_high')
            echo ($first['rating'] >= $last['rating'] ? "PASS" : "FAIL");
        else
            echo ($first['rating'] <= $last['rating'] ? "PASS" : "FAIL");
    } elseif (strpos($sort, 'salary') !== false) {
        echo "First: {$first['salary']}, Last: {$last['salary']} -> ";
        // Simple string check isn't enough for salary, but let's see output
        echo "CHECK MANUALLY";
    }
    echo "\n";
}
?>