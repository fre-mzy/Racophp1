
<?php
/**
 * RACO Website Health Check
 * Used by external uptime monitoring.
 */

// Only allow GET and HEAD requests.
$method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

if (!in_array($method, ['GET', 'HEAD'], true)) {
    http_response_code(405);
    header('Allow: GET, HEAD');
    exit;
}

// Return a simple successful response.
http_response_code(200);

header('Content-Type: text/plain; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('X-Content-Type-Options: nosniff');

echo 'RACO WEBSITE OK';
