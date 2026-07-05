<?php
// router.php
$uri = urldecode(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));

// Serve files from 'api' directory directly
if (strpos($uri, '/api/') === 0) {
    $apiFile = __DIR__ . $uri;
    if (file_exists($apiFile)) {
        require $apiFile;
        exit;
    }
}

// Serve static frontend files from 'public'
$publicFile = __DIR__ . '/public' . $uri;

// If it's a directory (like '/'), map to index.html
if (is_dir($publicFile)) {
    $publicFile = rtrim($publicFile, '/') . '/index.html';
}

if (file_exists($publicFile)) {
    // Basic MIME type handling for the built-in server serving from a subfolder
    $ext = pathinfo($publicFile, PATHINFO_EXTENSION);
    $mime = 'text/html';
    if ($ext === 'css') $mime = 'text/css';
    if ($ext === 'js') $mime = 'application/javascript';
    if ($ext === 'png') $mime = 'image/png';
    if ($ext === 'jpg' || $ext === 'jpeg') $mime = 'image/jpeg';
    
    header("Content-Type: $mime");
    readfile($publicFile);
    return true;
}

return false;
