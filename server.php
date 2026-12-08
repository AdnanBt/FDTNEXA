
<?php

// Custom Laravel development server router for FDTNexa.
// Adds the root service-worker scope permission.

$publicPath = __DIR__;

$uri = urldecode(
    parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?? ''
);

// Serve normal public files directly.
if (
    $uri !== '/' &&
    $uri !== '/build/sw.js' &&
    file_exists($publicPath . '/public' . $uri)
) {
    return false;
}

// Serve the service worker with permission to control the root scope.
if ($uri === '/build/sw.js') {
    header('Service-Worker-Allowed: /');
    header('Content-Type: application/javascript');

    readfile($publicPath . '/public/build/sw.js');
    exit;
}

// Pass all other requests to Laravel.
require_once $publicPath . '/public/index.php';
