<?php
declare(strict_types=1);

const RELEASE_DIR = '/srv/synapslabs/releases';
const SECRET_FILE = '/srv/synapslabs/download_secret.key';

function get_secret(): string {
    if (is_file(SECRET_FILE)) {
        return trim((string)file_get_contents(SECRET_FILE));
    }
    $env = getenv('SYNAPS_DOWNLOAD_SECRET');
    return $env ?: 'CHANGE_ME_IN_PRODUCTION';
}

function verify_token(string $token, string $expectedSlug): bool {
    $parts = explode('.', $token, 3);
    if (count($parts) !== 3) return false;
    [$slug, $expStr, $sig] = $parts;
    if (!hash_equals($expectedSlug, $slug)) return false;
    if (!ctype_digit($expStr) || (int)$expStr < time()) return false;
    $calc = hash_hmac('sha256', $slug . '.' . $expStr, get_secret());
    return hash_equals($calc, $sig);
}

$slug = basename((string)($_GET['slug'] ?? ''));
if ($slug === '' || !preg_match('/^[A-Za-z0-9_-]+$/', $slug)) {
    http_response_code(400);
    exit('Ungültiger Release-Slug');
}

$metaPath = RELEASE_DIR . '/' . $slug . '_release.json';
$meta = is_file($metaPath) ? json_decode((string)file_get_contents($metaPath), true) : null;
if (!is_array($meta) || (($meta['id'] ?? $slug) !== $slug)) {
    http_response_code(404);
    exit('Release nicht gefunden');
}

$access = (string)($meta['access'] ?? 'free');
if ($access === 'paid') {
    $token = (string)($_GET['token'] ?? '');
    if ($token === '' || !verify_token($token, $slug)) {
        http_response_code(403);
        exit('Gültiges Download-Token erforderlich');
    }
}

$archiveName = basename((string)($meta['archive_name'] ?? ($slug . '_release.zip')));
$zipPath = RELEASE_DIR . '/' . $archiveName;
if (!is_file($zipPath)) {
    http_response_code(404);
    exit('Archiv fehlt');
}

if (!empty($meta['sha256'])) {
    $actual = hash_file('sha256', $zipPath);
    if (!hash_equals(strtolower((string)$meta['sha256']), strtolower($actual))) {
        http_response_code(500);
        exit('SHA-256 Integritätsfehler');
    }
}

header('Content-Type: application/zip');
header('Content-Disposition: attachment; filename="' . $archiveName . '"');
header('Content-Length: ' . (string)filesize($zipPath));
header('X-Content-Type-Options: nosniff');
readfile($zipPath);
