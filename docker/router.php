<?php

/*
 * Router for PHP's built-in web server in the container (see entrypoint.sh). The built-in server drops headers set by a router
 * that hands a file back to it, so files under public/ are sent from here: Vite's hashed build files with a one-year immutable
 * cache header (browsers and Cloudflare keep them), other static files with a one-day cache. Everything else goes to Laravel.
 */
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH));
$public = dirname(__DIR__).'/public';
$file = $public.$path;

if ($path !== '/' && ! str_contains($path, '..') && ! str_ends_with($path, '.php') && is_file($file)) {
    $types = [
        'css' => 'text/css; charset=utf-8', 'js' => 'text/javascript; charset=utf-8', 'mjs' => 'text/javascript; charset=utf-8',
        'json' => 'application/json', 'map' => 'application/json', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg',
        'jpeg' => 'image/jpeg', 'webp' => 'image/webp', 'gif' => 'image/gif', 'ico' => 'image/x-icon', 'woff' => 'font/woff',
        'woff2' => 'font/woff2', 'ttf' => 'font/ttf', 'txt' => 'text/plain; charset=utf-8', 'xml' => 'application/xml',
        'mp4' => 'video/mp4', 'webm' => 'video/webm', 'pdf' => 'application/pdf', 'webmanifest' => 'application/manifest+json',
        'html' => 'text/html; charset=utf-8',
    ];
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    // Videos need byte ranges for seeking, which the built-in server already handles: leave those to it.
    if (in_array($ext, ['mp4', 'webm'], true)) {
        return false;
    }
    $mtime = filemtime($file);
    $etag = '"'.dechex($mtime).'-'.dechex(filesize($file)).'"';
    header('Content-Type: '.($types[$ext] ?? (mime_content_type($file) ?: 'application/octet-stream')));
    header(str_starts_with($path, '/build/assets/') ? 'Cache-Control: public, max-age=31536000, immutable' : 'Cache-Control: public, max-age=86400');
    header('ETag: '.$etag);
    header('Last-Modified: '.gmdate('D, d M Y H:i:s', $mtime).' GMT');
    header('X-Content-Type-Options: nosniff');
    if (($_SERVER['HTTP_IF_NONE_MATCH'] ?? '') === $etag) {
        http_response_code(304);

        return true;
    }
    header('Content-Length: '.filesize($file));
    if (($_SERVER['REQUEST_METHOD'] ?? 'GET') !== 'HEAD') {
        readfile($file);
    }

    return true;
}

$_SERVER['SCRIPT_FILENAME'] = $public.'/index.php';
require $public.'/index.php';
