<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
    @session_start();
}

$ordersClient = '/var/www/synapslabs.de/private/lib/orders_client.php';
if (is_file($ordersClient)) {
    require_once $ordersClient;
}

$bearer = isset($_SESSION['brain_token']) && is_string($_SESSION['brain_token'])
    ? $_SESSION['brain_token']
    : null;

$rawCatalog = function_exists('synaps_fetch_catalog') ? synaps_fetch_catalog($bearer) : [];
if (!is_array($rawCatalog)) {
    $rawCatalog = [];
}

$normalizeCat = static function (string $raw): string {
    $k = strtoupper(str_replace('-', '_', trim($raw)));
    $map = [
        'BINAURAL_BEATS' => 'binaural',
        'BINAURAL_SHOP'  => 'binaural',
        'SAMPLES'        => 'sample_pack',
        'SAMPLE_SHOP'    => 'sample_pack',
        'LOOPS'          => 'sample_pack',
        'FIRMWARE_PACK'  => 'firmware',
    ];
    return strtolower($map[$k] ?? $k);
};

$items = [];
foreach ($rawCatalog as $row) {
    if (!is_array($row)) {
        continue;
    }
    $priceCents = isset($row['price_cents'])
        ? (int)$row['price_cents']
        : (int)round(((float)($row['price'] ?? 0)) * 100);
    $access = strtolower((string)($row['access'] ?? ($row['license_type'] ?? '')));
    $isFree = !empty($row['is_free']) || ($access === 'free') || ($priceCents <= 0);
    $cat = $normalizeCat((string)($row['category'] ?? 'release'));
    if ($cat === '') {
        $cat = 'release';
    }
    $sku = (string)($row['sku'] ?? '');
    $slug = (string)($row['slug'] ?? ($sku !== '' ? $sku : ($row['id'] ?? '')));

    $items[] = [
        'id'           => (string)($row['id'] ?? $slug),
        'sku'          => $sku,
        'slug'         => $slug,
        'title'        => (string)($row['title'] ?? $row['name'] ?? 'Release'),
        'description'  => (string)($row['short_desc'] ?? $row['description'] ?? ''),
        'category'     => $cat,
        'format'       => (string)($row['format'] ?? ''),
        'access'       => $isFree ? 'free' : 'paid',
        'license_type' => $isFree ? 'free' : 'paid',
        'is_free'      => $isFree,
        'price_cents'  => $priceCents,
        'currency'     => (string)($row['currency'] ?? 'EUR'),
    ];
}

$type = strtolower(trim((string)($_GET['type'] ?? 'all')));
if (!in_array($type, ['all', 'paid', 'free'], true)) {
    $type = 'all';
}

$catFilter = $normalizeCat((string)($_GET['cat'] ?? $_GET['category'] ?? ''));
$q = mb_strtolower(trim((string)($_GET['q'] ?? '')));
$sort = (string)($_GET['sort'] ?? 'newest');
$page = max(1, (int)($_GET['page'] ?? 1));
$limit = min(100, max(1, (int)($_GET['limit'] ?? 24)));

$counts = [
    'all'  => count($items),
    'paid' => 0,
    'free' => 0,
];
$catMap = [];

foreach ($items as $it) {
    if ($it['is_free']) {
        $counts['free']++;
    } else {
        $counts['paid']++;
    }
    $c = $it['category'];
    $catMap[$c] = ($catMap[$c] ?? 0) + 1;
}
ksort($catMap);

$categories = [];
foreach ($catMap as $slug => $cnt) {
    $categories[] = [
        'slug'  => $slug,
        'label' => strtoupper($slug),
        'count' => $cnt,
    ];
}

$filtered = array_values(array_filter($items, static function (array $it) use ($type, $catFilter, $q): bool {
    if ($type === 'paid' && $it['is_free']) {
        return false;
    }
    if ($type === 'free' && !$it['is_free']) {
        return false;
    }
    if ($catFilter !== '' && $it['category'] !== $catFilter) {
        return false;
    }
    if ($q !== '') {
        $hay = mb_strtolower(implode(' ', [
            (string)$it['id'],
            (string)$it['sku'],
            (string)$it['title'],
            (string)$it['category'],
            (string)$it['format'],
            (string)$it['description'],
        ]));
        if (mb_strpos($hay, $q) === false) {
            return false;
        }
    }
    return true;
}));

usort($filtered, static function (array $a, array $b) use ($sort): int {
    return match ($sort) {
        'price_asc'  => ((int)$a['price_cents']) <=> ((int)$b['price_cents']),
        'price_desc' => ((int)$b['price_cents']) <=> ((int)$a['price_cents']),
        'title_asc'  => strcmp((string)$a['title'], (string)$b['title']),
        default      => 0,
    };
});

$total = count($filtered);
$pages = max(1, (int)ceil($total / $limit));
if ($page > $pages) {
    $page = $pages;
}
$offset = ($page - 1) * $limit;
$slice = array_slice($filtered, $offset, $limit);

echo json_encode([
    'releases'   => $slice,
    'items'      => $slice,
    'total'      => $total,
    'page'       => $page,
    'limit'      => $limit,
    'pages'      => $pages,
    'counts'     => $counts,
    'categories' => $categories,
], JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT);
