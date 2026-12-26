<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
require_once __DIR__ . '/../../private/lib/orders_client.php';

$user = current_user();
$errors = [];
$messages = [];

$bearer = isset($_SESSION['brain_token']) && is_string($_SESSION['brain_token'])
    ? $_SESSION['brain_token']
    : null;

$products = synaps_fetch_catalog($bearer);
$catFilter = strtolower(trim((string)($_GET['category'] ?? '')));
if ($catFilter !== '') {
    $products = array_values(array_filter($products, static function ($item) use ($catFilter) {
        return strtolower((string)($item['category'] ?? '')) === $catFilter;
    }));
}
$bySku = [];
foreach ($products as $p) {
    $skuKey = trim((string)($p['sku'] ?? ''));
    if ($skuKey !== '') {
        $bySku[$skuKey] = $p;
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'order_product') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Ungültiges CSRF-Token.';
    } elseif (!$user) {
        $errors[] = 'Bitte zuerst einloggen oder registrieren, um Downloads zu bestellen/freizuschalten.';
    } else {
        $sku = trim((string)($_POST['sku'] ?? ''));
        $prod = ($sku !== '' && isset($bySku[$sku])) ? $bySku[$sku] : null;

        if (!$prod) {
            $errors[] = 'Produkt nicht gefunden.';
        } else {
            $priceCents = (int)($prod['price_cents'] ?? 0);
            $isFree = ($priceCents === 0);
            $userId = (string)($user['brain_user_id'] ?? $user['id'] ?? '');
            $email  = (string)($user['email'] ?? '');

            $items = [[
                'sku'      => $sku,
                'quantity' => 1,
            ]];

            $res = synaps_checkout_order($userId, $email, $items, $isFree, $bearer);

            if (!empty($res['ok'])) {
                $orderNum = (string)($res['data']['order']['order_number'] ?? '');
                if ($isFree) {
                    $messages[] = 'Download freigeschaltet! Du findest ihn jetzt in deinem Konto unter "Meine Bestellungen & Downloads".';
                } else {
                    $messages[] = 'Bestellung ' . ($orderNum !== '' ? $orderNum . ' ' : '') . 'angelegt (Status: pending). Nach Zahlungseingang wird der Download freigeschaltet.';
                }
            } else {
                $detail = (string)($res['error'] ?? ($res['data']['error'] ?? ''));
                error_log(sprintf(
                    'synaps_checkout_order failed status=%s detail=%s user=%s sku=%s',
                    (string)($res['status'] ?? '?'),
                    $detail,
                    $userId,
                    $sku
                ));
                $errors[] = 'Fehler beim Anlegen der Bestellung.' . ($detail !== '' ? ' (' . $detail . ')' : '');
            }
        }
    }
}

$token = csrf_token();

render_header('Downloads & Shop — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="section-head">
        <h2>Downloads &amp; Digitale Produkte</h2>
        <a class="mono" href="/account/">Zum Konto &rarr;</a>
      </div>

      <?php foreach ($errors as $err): ?>
        <div class="alert alert-err"><?= e($err) ?></div>
      <?php endforeach; ?>
      <?php foreach ($messages as $msg): ?>
        <div class="alert alert-ok"><?= e($msg) ?></div>
      <?php endforeach; ?>

      <?php if (!$products): ?>
        <div class="alert alert-err">Katalog aktuell nicht erreichbar.</div>
      <?php endif; ?>

      <div class="grid">
        <?php foreach ($products as $p): ?>
          <?php
            $sku = (string)($p['sku'] ?? '');
            $priceCents = (int)($p['price_cents'] ?? 0);
            $currency = (string)($p['currency'] ?? 'EUR');
            $category = (string)($p['category'] ?? 'digital');
            $version = (string)($p['version'] ?? '');
          ?>
          <article class="card">
            <div>
              <div class="card-tag">
                <?= e(strtoupper($category)) ?>
                <?= $version !== '' ? ' · v' . e($version) : '' ?>
                · <?= e($sku) ?>
              </div>
              <h3><?= e((string)($p['title'] ?? $sku)) ?></h3>
              <?php if (!empty($p['summary'])): ?>
                <p class="muted" style="margin-top: 6px;"><?= e((string)$p['summary']) ?></p>
              <?php endif; ?>
              <p class="mono" style="color: var(--warn); margin-top: 8px;">
                <?= $priceCents === 0 ? 'KOSTENLOS' : e(format_eur($priceCents)) . ($currency !== 'EUR' ? ' ' . e($currency) : '') ?>
              </p>
            </div>
            <div class="card-foot" style="border-top:none; padding-top:0; margin-top:16px;">
              <?php if ($user): ?>
                <form method="post" style="margin:0;">
                  <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                  <input type="hidden" name="action" value="order_product">
                  <input type="hidden" name="sku" value="<?= e($sku) ?>">
                  <button class="btn btn-primary" type="submit">
                    <?= $priceCents === 0 ? 'Download freischalten' : 'Jetzt bestellen' ?>
                  </button>
                </form>
              <?php else: ?>
                <a class="btn" href="/account/">Login / Registrieren zum Laden</a>
              <?php endif; ?>
            </div>
          </article>
        <?php endforeach; ?>
      </div>
    </div>
  </main>
<?php render_footer(); ?>
