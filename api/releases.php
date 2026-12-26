<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
$dir = '/srv/synapslabs/releases';
$items = [];

if (is_dir($dir)) {
    foreach (glob($dir . '/*_release.json') ?: [] as $metaFile) {
        $data = json_decode((string)file_get_contents($metaFile), true);
        if (!is_array($data)) continue;
        $slug = basename((string)($data['slug'] ?? $data['id'] ?? ''));
        if ($slug === '') continue;
        $access = ($data['access'] ?? 'free') === 'paid' ? 'paid' : 'free';
        $items[] = [
            'id' => $slug,
            'title' => (string)($data['title'] ?? $slug),
            'category' => (string)($data['category'] ?? 'binaural'),
            'access' => $access,
            'price_cents' => $access === 'paid' ? (int)($data['price_cents'] ?? 0) : 0,
            'currency' => (string)($data['currency'] ?? 'EUR'),
            'size_bytes' => (int)($data['size_bytes'] ?? 0),
            'sha256' => (string)($data['sha256'] ?? ''),
            'download_url' => $access === 'free'
                ? '/download.php?slug=' . rawurlencode($slug)
                : '/checkout.php?slug=' . rawurlencode($slug),
        ];
    }
}

echo json_encode(['releases' => $items], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
