<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

$allowedOrigins = [
    'https://www.synapslabs.de',
    'https://synapslabs.de',
];
$origin = $_SERVER['HTTP_ORIGIN'] ?? '';
if (in_array($origin, $allowedOrigins, true)) {
    header('Access-Control-Allow-Origin: ' . $origin);
    header('Access-Control-Allow-Credentials: true');
    header('Access-Control-Allow-Headers: Content-Type, Authorization');
    header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
}

if (($_SERVER['REQUEST_METHOD'] ?? '') === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$brainBaseUrl = rtrim((string)(getenv('SYNAPS_BRAIN_URL') ?: 'http://127.0.0.1:18787'), '/');
$keyId        = (string)(getenv('SYNAPS_PROXY_KEY_ID') ?: '');
$secret       = (string)(getenv('SYNAPS_PROXY_SECRET') ?: '');

if ($keyId === '' || $secret === '') {
    http_response_code(503);
    echo json_encode(['error' => 'Brain proxy not configured'], JSON_THROW_ON_ERROR);
    exit;
}

$routeMap = [
    'GET:bootstrap'      => '/v1/public/bootstrap',
    'GET:catalog'        => '/v1/public/catalog',
    'POST:auth/register' => '/v1/auth/register',
    'POST:auth/login'    => '/v1/auth/login',
    'GET:account/me'     => '/v1/account/me',
    'GET:account/orders' => '/v1/account/orders',
    'POST:downloads/verify' => '/v1/downloads/verify',
];

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$route  = trim((string)($_GET['route'] ?? ''), '/');
$mapKey = $method . ':' . $route;

if (!isset($routeMap[$mapKey])) {
    http_response_code(404);
    echo json_encode(['error' => 'Unknown route'], JSON_THROW_ON_ERROR);
    exit;
}

$targetPath = $routeMap[$mapKey];
$rawBody    = ($method === 'POST') ? (file_get_contents('php://input') ?: '') : '';
$timestamp  = (string)time();
$nonce      = bin2hex(random_bytes(16));
$bodyHash   = hash('sha256', $rawBody);
$signingStr = implode("\n", [$method, $targetPath, $timestamp, $nonce, $bodyHash]);
$signature  = hash_hmac('sha256', $signingStr, $secret);

$headers = [
    'Accept: application/json',
    'Content-Type: application/json',
    'X-Synaps-Key-Id: ' . $keyId,
    'X-Synaps-Timestamp: ' . $timestamp,
    'X-Synaps-Nonce: ' . $nonce,
    'X-Synaps-Signature: ' . $signature,
];

if (!empty($_SERVER['HTTP_AUTHORIZATION'])) {
    $headers[] = 'Authorization: ' . $_SERVER['HTTP_AUTHORIZATION'];
}
if (!empty($_COOKIE['synaps_session'])) {
    $headers[] = 'X-Synaps-Session: ' . $_COOKIE['synaps_session'];
}

$ch = curl_init($brainBaseUrl . $targetPath);
curl_setopt_array($ch, [
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_CUSTOMREQUEST  => $method,
    CURLOPT_HTTPHEADER     => $headers,
    CURLOPT_TIMEOUT        => 8,
    CURLOPT_CONNECTTIMEOUT => 3,
]);
if ($method === 'POST') {
    curl_setopt($ch, CURLOPT_POSTFIELDS, $rawBody);
}

$responseBody = curl_exec($ch);
$curlErr      = curl_error($ch);
$statusCode   = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($responseBody === false) {
    http_response_code(502);
    echo json_encode(['error' => 'Brain upstream unreachable', 'detail' => $curlErr], JSON_THROW_ON_ERROR);
    exit;
}

http_response_code($statusCode > 0 ? $statusCode : 502);
echo $responseBody;
