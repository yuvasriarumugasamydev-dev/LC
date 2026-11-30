<?php
// Life Changers Ind — PHP Built-in Server Router for Clean URLs

$rawUri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$decodedUri = rawurldecode($rawUri);
$path = __DIR__ . str_replace('/', DIRECTORY_SEPARATOR, $decodedUri);

$mimes = [
    'css'   => 'text/css; charset=utf-8',
    'js'    => 'application/javascript; charset=utf-8',
    'json'  => 'application/json; charset=utf-8',
    'png'   => 'image/png',
    'jpg'   => 'image/jpeg',
    'jpeg'  => 'image/jpeg',
    'gif'   => 'image/gif',
    'webp'  => 'image/webp',
    'svg'   => 'image/svg+xml',
    'ico'   => 'image/x-icon',
    'pdf'   => 'application/pdf',
    'woff'  => 'font/woff',
    'woff2' => 'font/woff2',
    'ttf'   => 'font/ttf',
    'eot'   => 'application/vnd.ms-fontobject',
    'mp4'   => 'video/mp4',
    'webm'  => 'video/webm',
];

$ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

// 1. If static asset file exists, serve it directly
if ($decodedUri !== '/' && is_file($path)) {
    if (isset($mimes[$ext])) {
        header('Content-Type: ' . $mimes[$ext]);
        header('Content-Length: ' . filesize($path));
        header('Cache-Control: public, max-age=86400');
        readfile($path);
        exit;
    }
    if ($ext === 'html') {
        header('Content-Type: text/html; charset=utf-8');
        include $path;
        exit;
    }
    if ($ext === 'php') {
        include $path;
        exit;
    }
    return false;
}

// 2. If matching .html file exists for clean URL (e.g. /team -> /team.html)
if (is_file($path . '.html')) {
    header('Content-Type: text/html; charset=utf-8');
    include $path . '.html';
    exit;
}

// 3. If matching .php file exists for clean URL
if (is_file($path . '.php')) {
    include $path . '.php';
    exit;
}

// 4. Do not fallback to index.html for non-existent static assets (images, css, js)
if (isset($mimes[$ext])) {
    http_response_code(404);
    header('Content-Type: text/plain; charset=utf-8');
    echo '404 Not Found';
    exit;
}

// 5. Fallback to index.html for root or page routes
if (is_file(__DIR__ . DIRECTORY_SEPARATOR . 'index.html')) {
    header('Content-Type: text/html; charset=utf-8');
    include __DIR__ . DIRECTORY_SEPARATOR . 'index.html';
    exit;
}

return false;
