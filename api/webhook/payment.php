<?php
declare(strict_types=1);

require_once __DIR__ . '/../../../private/lib/orders_client.php';

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['ok' => false, 'error' => 'method_not_allowed']);
    exit;
}

$raw    = file_get_contents('php://input') ?: '';
$sig    = (string)($_SERVER['HTTP_X_SYNAPS_WEBHOOK_SIGNATURE'] ?? '');
$secret = (string)(getenv('SYNAPS_WEBHOOK_SECRET') ?: '');

if ($secret !== '') {
    $expected = hash_hmac('sha256', $raw, $secret);
    if ($sig === '' || !hash_equals($expected, $sig)) {
        http_response_code(401);
        echo json_encode(['ok' => false, 'error' => 'invalid_signature']);
        exit;
    }
}

$data = json_decode($raw, true);
if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'invalid_json']);
    exit;
}

$orderNumber = trim((string)($data['order_number'] ?? ''));
$orderId     = trim((string)($data['order_id'] ?? ''));
$email       = trim((string)($data['email'] ?? 'mail@synapslabs.de'));

if ($orderNumber === '' && $orderId === '') {
    http_response_code(400);
    echo json_encode(['ok' => false, 'error' => 'order_identifier_required']);
    exit;
}

$body = ['actor_user_id' => null];
if ($orderId !== '') {
    $body['order_id'] = $orderId;
} else {
    $body['order_number'] = $orderNumber;
}

$res = synaps_brain_post_signed('/v1/orders/mark-paid', $body);
if (!$res['ok']) {
    http_response_code((int)($res['status'] ?: 502));
    echo json_encode($res, JSON_UNESCAPED_UNICODE);
    exit;
}

$order = $res['data']['order'] ?? [];
$num   = (string)($order['order_number'] ?? $orderNumber);
if ($num !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
    synaps_send_order_confirmation($email, $num, (string)($order['status'] ?? 'paid'), []);
}

http_response_code(200);
echo json_encode(['ok' => true, 'order' => $order], JSON_UNESCAPED_UNICODE);
