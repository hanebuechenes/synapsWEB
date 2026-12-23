<?php
declare(strict_types=1);
require_once __DIR__ . '/../assets/layout.php';
require_once __DIR__ . '/../../private/lib/support_client.php';

$user = current_user();
if (!$user || !is_admin_user($user)) {
    http_response_code(403);
    render_header('Zugriff verweigert — synapsLABS');
    ?>
    <main class="section">
      <div class="wrap">
        <div class="panel">
          <h2>403 — Kein Admin-Zugriff</h2>
          <p class="lead">Diese Seite ist nur für freigeschaltete Administratoren zugänglich.</p>
          <a class="btn" href="/account/">Zum Kundenkonto</a>
        </div>
      </div>
    </main>
    <?php
    render_footer();
    exit;
}

$errors = [];
$messages = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && ($_POST['action'] ?? '') === 'set_order_status') {
    if (!verify_csrf($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Ungültiges CSRF-Token.';
    } else {
        $orderId = (int)($_POST['order_id'] ?? 0);
        $newStatus = (string)($_POST['status'] ?? '');
        $allowed = ['pending', 'paid', 'cancelled'];

        if ($orderId <= 0 || !in_array($newStatus, $allowed, true)) {
            $errors[] = 'Ungültige Bestell-ID oder ungültiger Status.';
        } else {
            $paidAt = ($newStatus === 'paid') ? date('Y-m-d H:i:s') : null;
            $upd = db()->prepare('
                UPDATE orders
                SET status = :status,
                    paid_at = COALESCE(:paid_at, paid_at)
                WHERE id = :id
            ');
            if ($newStatus !== 'paid') {
                $upd = db()->prepare('
                    UPDATE orders
                    SET status = :status,
                        paid_at = NULL
                    WHERE id = :id
                ');
                $upd->execute([':status' => $newStatus, ':id' => $orderId]);
            } else {
                $upd->execute([':status' => $newStatus, ':paid_at' => $paidAt, ':id' => $orderId]);
            }
            $messages[] = 'Bestellung #' . $orderId . ' auf Status "' . $newStatus . '" gesetzt.';
        }
    }
}

$resOrders = synaps_admin_orders();
$orders = $resOrders['ok'] ? ($resOrders['data']['orders'] ?? []) : [];

$token = csrf_token();
render_header('Bestellverwaltung (Admin) — synapsLABS');
?>
  <main class="section">
    <div class="wrap">
      <div class="section-head">
        <h2>Bestellverwaltung</h2>
        <a class="mono" href="/account/">&larr; Zurück zum Konto</a>
      </div>

      <?php foreach ($errors as $err): ?>
        <div class="alert alert-err"><?= e($err) ?></div>
      <?php endforeach; ?>
      <?php foreach ($messages as $msg): ?>
        <div class="alert alert-ok"><?= e($msg) ?></div>
      <?php endforeach; ?>

      <div class="panel">
        <h3>Bestellungen (letzte 100)</h3>
        <?php if (!$orders): ?>
          <p class="mono" style="color: var(--muted);">Noch keine Bestellungen vorhanden.</p>
        <?php else: ?>
          <div class="table-wrap">
            <table>
              <thead>
                <tr>
                  <th>Bestellnr.</th>
                  <th>Kunde</th>
                  <th>Produkte</th>
                  <th>Betrag</th>
                  <th>Status</th>
                  <th>Bezahlt am</th>
                  <th>Aktion</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($orders as $o): ?>
                  <tr>
                    <td class="mono"><?= e((string)$o['order_number']) ?></td>
                    <td>
                      <?= e((string)$o['display_name']) ?><br>
                      <span style="color:var(--muted); font-size:0.8rem;"><?= e((string)$o['email']) ?></span>
                    </td>
                    <td><?= e((string)($o['items'] ?? '-')) ?></td>
                    <td class="mono"><?= e(format_eur((int)$o['total_cents'])) ?></td>
                    <td class="mono"><?= e((string)$o['status']) ?></td>
                    <td class="mono"><?= e((string)($o['paid_at'] ?? '-')) ?></td>
                    <td>
                      <form method="post" style="display:flex; gap:6px; align-items:center; margin:0;">
                        <input type="hidden" name="csrf_token" value="<?= e($token) ?>">
                        <input type="hidden" name="action" value="set_order_status">
                        <input type="hidden" name="order_id" value="<?= (int)$o['id'] ?>">
                        <select name="status">
                          <option value="pending" <?= $o['status'] === 'pending' ? 'selected' : '' ?>>pending</option>
                          <option value="paid" <?= $o['status'] === 'paid' ? 'selected' : '' ?>>paid</option>
                          <option value="cancelled" <?= $o['status'] === 'cancelled' ? 'selected' : '' ?>>cancelled</option>
                        </select>
                        <button class="btn btn-primary" type="submit">Speichern</button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </main>
<?php render_footer(); ?>
