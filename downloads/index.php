<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';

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
        $stmt = db()->prepare('SELECT id, title, price_cents FROM products WHERE id = :id AND is_active = 1 LIMIT 1');
        $stmt->execute([':id' => $productId]);
        $prod = $stmt->fetch();

        if (!$prod) {
            $errors[] = 'Produkt nicht gefunden.';
        } else {
            $priceCents = (int)$prod['price_cents'];
            $isFree = ($priceCents === 0);
            $status = $isFree ? 'paid' : 'pending';
            $paidAt = $isFree ? date('Y-m-d H:i:s') : null;
            $orderNo = 'SL-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $dlToken = bin2hex(random_bytes(24));

            $pdo = db();
            $pdo->beginTransaction();
            try {
                $insOrder = $pdo->prepare('
                    INSERT INTO orders (order_number, user_id, total_cents, currency, payment_method, status, paid_at)
                    VALUES (:order_no, :uid, :total, :curr, :method, :status, :paid_at)
                ');
                $insOrder->execute([
                    ':order_no' => $orderNo,
                    ':uid'      => (int)$user['id'],
                    ':total'    => $priceCents,
                    ':curr'     => 'EUR',
                    ':method'   => $isFree ? 'free' : 'manual_transfer',
                    ':status'   => $status,
                    ':paid_at'  => $paidAt,
                ]);
                $orderId = (int)$pdo->lastInsertId();

                $insItem = $pdo->prepare('
                    INSERT INTO order_items (order_id, product_id, price_cents, download_token, max_downloads)
                    VALUES (:oid, :pid, :price, :token, 10)
                ');
                $insItem->execute([
                    ':oid'   => $orderId,
                    ':pid'   => (int)$prod['id'],
                    ':price' => $priceCents,
                    ':token' => $dlToken,
                ]);
                $pdo->commit();

                if ($isFree) {
                    $messages[] = 'Download freigeschaltet! Du findest ihn jetzt in deinem Konto unter "Meine Bestellungen & Downloads".';
                } else {
                    $messages[] = 'Bestellung ' . $orderNo . ' angelegt (Status: pending). Nach Zahlungseingang wird der Download freigeschaltet.';
                }
            } catch (Throwable $e) {
                $pdo->rollBack();
                $errors[] = 'Fehler beim Anlegen der Bestellung.';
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
