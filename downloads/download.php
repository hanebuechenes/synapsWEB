<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/auth.php';

$user = current_user();
if (!$user) {
    http_response_code(403);
    exit('Bitte zuerst einloggen.');
}

$dlToken = trim((string)($_GET['token'] ?? ''));
if ($dlToken === '' || !preg_match('/^[A-Za-z0-9._-]{16,128}$/', $dlToken)) {
    http_response_code(400);
    exit('Ungültiger Token.');
}

$brainBaseUrl = rtrim((string)(getenv('SYNAPS_BRAIN_URL') ?: 'http://127.0.0.1:18787'), '/');
$keyId        = (string)(getenv('SYNAPS_PROXY_KEY_ID') ?: '');
$secret       = (string)(getenv('SYNAPS_PROXY_SECRET') ?: '');

if ($keyId === '' || $secret === '') {
    http_response_code(503);
    exit('Download-Proxy nicht konfiguriert.');
}

$method     = 'POST';
$targetPath = '/v1/downloads/verify';
$payload    = json_encode(['token' => $dlToken, 'user_id' => (string)$user['id']], JSON_THROW_ON_ERROR);
$timestamp  = (string)time();
$nonce      = bin2hex(random_bytes(16));
$bodyHash   = hash('sha256', $payload);
$signingStr = implode("\n", [$method, $targetPath, $timestamp, $nonce, $bodyHash]);
$signature  = hash_hmac('sha256', $signingStr, $secret);

$ch = curl_init($brainBaseUrl . $targetPath);
curl_setopt_array($ch, [
    CURLOPT_POST           => true,
    CURLOPT_RETURNTRANSFER => true,
    CURLOPT_TIMEOUT        => 8,
    CURLOPT_CONNECTTIMEOUT => 3,
    CURLOPT_POSTFIELDS     => $payload,
    CURLOPT_HTTPHEADER     => [
        'Accept: application/json',
        'Content-Type: application/json',
        'X-Synaps-Key-Id: ' . $keyId,
        'X-Synaps-Timestamp: ' . $timestamp,
        'X-Synaps-Nonce: ' . $nonce,
        'X-Synaps-Signature: ' . $signature,
    ],
]);
$raw  = curl_exec($ch);
$code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($raw === false || $code !== 200) {
    http_response_code($code > 0 ? $code : 502);
    exit('Download nicht freigeschaltet.');
}

$grant = json_decode($raw, true, 512, JSON_THROW_ON_ERROR);
$storagePath = trim((string)($grant['storage_path'] ?? ''));

$allowedDirs = [
    realpath('/var/www/synapslabs.de/private/downloads'),
    realpath('/srv/synapslabs/releases'),
];
$allowedDirs = array_values(array_filter($allowedDirs, static fn($d) => is_string($d) && $d !== ''));

$filePath = false;
if ($storagePath !== '') {
    foreach ($allowedDirs as $baseDir) {
        $candidate = str_starts_with($storagePath, '/')
            ? realpath($storagePath)
            : realpath($baseDir . '/' . ltrim($storagePath, '/'));

        if (
            is_string($candidate) &&
            str_starts_with($candidate, $baseDir . DIRECTORY_SEPARATOR) &&
            is_file($candidate) &&
            is_readable($candidate)
        ) {
            $filePath = $candidate;
            break;
        }
    }
}

if ($filePath === false) {
    http_response_code(404);
    exit('Datei nicht gefunden.');
}

while (ob_get_level() > 0) {
    ob_end_clean();
}

$safeName = preg_replace('/[^A-Za-z0-9._-]/', '_', basename($filePath)) ?: 'download.bin';
$size = filesize($filePath);

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $safeName . '"');
if ($size !== false) {
    header('Content-Length: ' . (string)$size);
}
header('Cache-Control: private, no-store, max-age=0');
header('X-Content-Type-Options: nosniff');

if (readfile($filePath) === false) {
    http_response_code(500);
    exit('Fehler beim Ausliefern der Datei.');
}
exit;
