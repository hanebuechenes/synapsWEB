<?php
declare(strict_types=1);

require_once __DIR__ . '/../../assets/auth.php';
require_once __DIR__ . '/../../private/lib/orders_client.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method_not_allowed']);
    exit;
}

$user = current_user();
if (!$user && !empty($_SESSION['brain_token']) && is_array($_SESSION['brain_user'] ?? null)) {
    $user = [
        'id'    => (string)($_SESSION['brain_user']['id'] ?? ''),
        'email' => (string)($_SESSION['brain_user']['email'] ?? ''),
    ];
}
if (!$user || empty($user['id'])) {
    http_response_code(403);
    echo json_encode(['ok' => false, 'error' => 'auth_required']);
    exit;
}

$rawInput = file_get_contents('php://input') ?: '';
$input    = json_decode($rawInput, true);
if (!is_array($input)) {
    $input = $_POST;
}

$items = $input['items'] ?? [];
if (!is_array($items) || $items === []) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'items_required']);
    exit;
}

$normalized = [];
foreach ($items as $it) {
    if (!is_array($it)) {
        continue;
    }
    $sku = trim((string)($it['sku'] ?? ''));
    $qty = max(1, min(20, (int)($it['quantity'] ?? 1)));
    if ($sku !== '') {
        $normalized[] = ['sku' => $sku, 'quantity' => $qty];
    }
}
if ($normalized === []) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'invalid_items']);
    exit;
}

$autoPay     = !empty($input['auto_pay']);
$bearerToken = is_string($_SESSION['brain_token'] ?? null) ? $_SESSION['brain_token'] : null;
$email       = trim((string)($user['email'] ?? ''));
if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $email = 'mail@synapslabs.de';
}

$result = synaps_checkout_order(
    (string)$user['id'],
    $email,
    $normalized,
    $autoPay,
    $bearerToken
);

$code = (int)($result['status'] ?? 500);
http_response_code($code > 0 ? $code : 502);
echo json_encode($result, JSON_UNESCAPED_UNICODE);
