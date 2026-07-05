<?php
error_log("Router called with URI: " . $_SERVER['REQUEST_URI']);
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$publicFile = __DIR__ . '/public' . $uri;

if (is_dir($publicFile)) {
    $publicFile = rtrim($publicFile, '/') . '/index.html';
}
error_log("Public file resolved to: " . $publicFile);
error_log("File exists: " . (file_exists($publicFile) ? 'yes' : 'no'));

if (file_exists($publicFile)) {
    $ext = pathinfo($publicFile, PATHINFO_EXTENSION);
    $mime = 'text/html';
    header("Content-Type: $mime");
    readfile($publicFile);
    error_log("Returning true");
    return true;
}

error_log("Returning false");
return false;
