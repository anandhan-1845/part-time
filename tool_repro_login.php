<?php
// tool_repro_login.php
$url = 'http://localhost:8080/api/admin/login.php';
$data = ['username' => 'admin', 'password' => 'admin123'];

$context = stream_context_create([
    'http' => [
        'method' => 'POST',
        'header' => "Content-Type: application/json\r\n",
        'content' => json_encode($data),
        'ignore_errors' => true
    ]
]);

$response = file_get_contents($url, false, $context);
echo "Response: " . $response . "\n";
if (isset($http_response_header)) {
    echo "Headers: " . print_r($http_response_header, true) . "\n";
}
?>