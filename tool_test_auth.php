<?php
// tool_test_auth.php

function test($url, $expectCode, $desc)
{
    global $context_no_cookie;
    echo "Testing $desc ($url)...\n";
    $headers = get_headers($url, 1);
    $code = substr($headers[0], 9, 3);
    if ($code == $expectCode) {
        echo "[PASS] Got $code as expected.\n";
    } else {
        echo "[FAIL] Expected $expectCode, got $code.\n";
    }
}

// 1. Test pending_jobs.php without auth -> should be 401
$url = 'http://localhost:8080/api/admin/pending_jobs.php';
$context = stream_context_create(['http' => ['ignore_errors' => true]]);
$response = file_get_contents($url, false, $context);
$headers = $http_response_header;
$code = substr($headers[0], 9, 3);
echo "Testing pending_jobs.php without auth... Got $code. " . ($code == 401 ? "[PASS]" : "[FAIL]") . "\n";


// 2. Test check_auth.php without auth -> should be 401
$url = 'http://localhost:8080/api/admin/check_auth.php';
$response = file_get_contents($url, false, $context);
$headers = $http_response_header;
$code = substr($headers[0], 9, 3);
echo "Testing check_auth.php without auth... Got $code. " . ($code == 401 ? "[PASS]" : "[FAIL]") . "\n";

?>