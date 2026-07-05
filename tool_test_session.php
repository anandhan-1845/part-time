<?php
// tool_test_session.php

$loginUrl = 'http://localhost:8080/api/admin/login.php';
$checkUrl = 'http://localhost:8080/api/admin/check_auth.php';

// 1. Login
echo "Logging in...\n";
$data = json_encode(['username' => 'admin', 'password' => 'admin123']);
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
        $cookie = substr($header, 11); // remove 'Set-Cookie: '
        $cookie = explode(';', $cookie)[0]; // get just the PHPSESSID=... part
        break;
    }
}

echo "Login Response Code: " . substr($headers[0], 9, 3) . "\n";
echo "Got Cookie: $cookie\n";

if (empty($cookie)) {
    die("FAILED: No cookie received.\n");
}

// 2. Check Auth using Cookie
echo "Checking Auth with Cookie...\n";
$opts = [
    'http' => [
        'method' => 'GET',
        'header' => "Cookie: $cookie\r\n",
        'ignore_errors' => true
    ]
];
$context = stream_context_create($opts);
$response = file_get_contents($checkUrl, false, $context);
$headers = $http_response_header;

echo "Check Auth Response Code: " . substr($headers[0], 9, 3) . "\n";
echo "Response Body: $response\n";

if (strpos($response, '"success":true') !== false) {
    echo "SUCCESS: Session persisted.\n";
} else {
    echo "FAILED: Session lost.\n";
}
?>