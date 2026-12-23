<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
require_once __DIR__ . '/../../private/lib/orders_client.php';

$user = current_user();
$errors = [];
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'order_product') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Ungültiges CSRF-Token.';
    } elseif (!$user) {
        $errors[] = 'Bitte zuerst einloggen oder registrieren, um Downloads zu bestellen/freizuschalten.';
    } else {
        $productId = (int)($_POST['product_id'] ?? 0);
        $stmt = db()->prepare('SELECT id, slug, title, price_cents FROM products WHERE id = :id AND is_active = 1 LIMIT 1');
        $stmt->execute([':id' => $productId]);
        $prod = $stmt->fetch();

        if (!$prod) {
            $errors[] = 'Produkt nicht gefunden.';
        } else {
            $skuMap = [
                'synapsesp-starter-pack'   => 'SL-ESP-001',
                'synaps-dsp-sample-pack-v1' => 'SL-SMP-002',
            ];
            $slug = trim((string)($prod['slug'] ?? ''));
            $sku = $skuMap[$slug] ?? $slug;

            if ($sku === '') {
                $errors[] = 'Produkt-SKU fehlt.';
            } else {
                $priceCents = (int)$prod['price_cents'];
                $isFree = ($priceCents === 0);
                $userId = (string)($user['brain_user_id'] ?? $user['id'] ?? '');
                $email  = (string)($user['email'] ?? '');
                $bearer = isset($_SESSION['brain_token']) && is_string($_SESSION['brain_token'])
                    ? $_SESSION['brain_token']
                    : null;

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
}

$products = db()->query('
    SELECT id, slug, title, category, price_cents, version
    FROM products
    WHERE is_active = 1
    ORDER BY id ASC
')->fetchAll();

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

      <div class="grid">
        <?php foreach ($products as $p): ?>
          <article class="card">
            <div>
              <div class="card-tag"><?= e(strtoupper((string)$p['category'])) ?> · v<?= e((string)$p['version']) ?></div>
              <h3><?= e((string)$p['title']) ?></h3>
              <p class="mono" style="color: var(--warn); margin-top: 8px;">
                <?= (int)$p['price_cents'] === 0 ? 'KOSTENLOS' : e(format_eur((int)$p['price_cents'])) ?>
              </p>
            </div>
            <div class="card-foot" style="border-top:none; padding-top:0; margin-top:16px;">
              <?php if ($user): ?>
                <form method="post" style="margin:0;">
                  <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                  <input type="hidden" name="action" value="order_product">
                  <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">
                  <button class="btn btn-primary" type="submit">
                    <?= (int)$p['price_cents'] === 0 ? 'Download freischalten' : 'Jetzt bestellen' ?>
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
