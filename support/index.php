<?php
declare(strict_types=1);

require_once __DIR__ . '/../assets/layout.php';
require_once __DIR__ . '/../../private/lib/support_client.php';

$user = current_user();
if (!$user && !empty($_SESSION['brain_token']) && is_array($_SESSION['brain_user'] ?? null)) {
    $user = [
        'id'    => (string)($_SESSION['brain_user']['id'] ?? ''),
        'email' => (string)($_SESSION['brain_user']['email'] ?? ''),
    ];
}
if (!$user || empty($user['id'])) {
    http_response_code(403);
    render_header('synapsLABS — Support');
    echo '<main class="wrap"><section class="card"><h1>Bitte zuerst einloggen</h1></section></main>';
    render_footer();
    exit;
}

$flash = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string)($_POST['action'] ?? '');
    if ($action === 'create_ticket') {
        $subject  = trim((string)($_POST['subject'] ?? ''));
        $category = trim((string)($_POST['category'] ?? 'general'));
        $priority = trim((string)($_POST['priority'] ?? 'normal'));
        $orderId  = trim((string)($_POST['order_id'] ?? '')) ?: null;
        $message  = trim((string)($_POST['message'] ?? ''));
        if ($subject === '' || $message === '') {
            $error = 'Betreff und Nachricht sind Pflichtfelder.';
        } else {
            $res = synaps_ticket_create((string)$user['id'], $subject, $message, $category, $priority, $orderId);
            if ($res['ok']) {
                $flash = 'Ticket erstellt: ' . ($res['data']['ticket']['ticket_number'] ?? '');
            } else {
                $error = 'Ticket konnte nicht erstellt werden (HTTP ' . ($res['status'] ?? 500) . ').';
            }
        }
    } elseif ($action === 'reply_ticket') {
        $ticketId = trim((string)($_POST['ticket_id'] ?? ''));
        $message  = trim((string)($_POST['message'] ?? ''));
        if ($ticketId !== '' && $message !== '') {
            $res = synaps_ticket_reply($ticketId, 'customer', (string)$user['id'], $message);
            if ($res['ok']) {
                $flash = 'Antwort gespeichert.';
            } else {
                $error = 'Antwort fehlgeschlagen (HTTP ' . ($res['status'] ?? 500) . ').';
            }
        }
    }
}

$overview = synaps_account_overview((string)$user['id']);
$data     = $overview['ok'] ? ($overview['data'] ?? []) : [];
$orders   = $data['orders'] ?? [];
$tickets  = $data['tickets'] ?? [];

render_header('synapsLABS — Support & Tickets');
?>
<main class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
    <h1 style="margin:0;">Support &amp; Tickets</h1>
    <a class="btn secondary" href="/account/">Zurück zum Konto</a>
  </div>

  <?php if ($flash): ?><section class="card"><p><?= e($flash) ?></p></section><?php endif; ?>
  <?php if ($error): ?><section class="card"><p class="muted"><?= e($error) ?></p></section><?php endif; ?>

  <div style="display:grid;grid-template-columns:1fr 1.35fr;gap:20px;align-items:start;">
    <section class="card">
      <h2>Neues Ticket</h2>
      <form method="post" style="display:flex;flex-direction:column;gap:10px;">
        <input type="hidden" name="action" value="create_ticket">
        <label class="muted">Betreff
          <input type="text" name="subject" required placeholder="z. B. Firmware-Pack / Download-Limit" style="width:100%;margin-top:4px;background:#050b16;color:#e6eef8;border:1px solid rgba(125,211,252,0.32);border-radius:12px;padding:10px 12px;caret-color:#facc15;">
        </label>
        <label class="muted">Kategorie
          <select name="category" style="width:100%;margin-top:4px;">
            <option value="general">Allgemein</option>
            <option value="order">Bestellung &amp; Downloads</option>
            <option value="hardware">Hardware / synapsESP</option>
            <option value="dsp">synapsDSP / Samples</option>
          </select>
        </label>
        <label class="muted">Priorität
          <select name="priority" style="width:100%;margin-top:4px;">
            <option value="normal">Normal</option>
            <option value="high">Hoch</option>
            <option value="low">Niedrig</option>
          </select>
        </label>
        <label class="muted">Bestellung (optional)
          <select name="order_id" style="width:100%;margin-top:4px;">
            <option value="">— keine —</option>
            <?php foreach ($orders as $o): ?>
              <option value="<?= e((string)$o['id']) ?>"><?= e((string)$o['order_number']) ?> (<?= e((string)$o['status']) ?>)</option>
            <?php endforeach; ?>
          </select>
        </label>
        <label class="muted">Nachricht
          <textarea name="message" rows="5" required style="width:100%;margin-top:4px;min-height:112px;background:#050b16;background-color:#050b16;color:#e6eef8;border:1px solid rgba(125,211,252,0.34);border-radius:12px;padding:10px 12px;caret-color:#facc15;box-sizing:border-box;"></textarea>
        </label>
        <button class="btn" type="submit">Ticket absenden</button>
      </form>
    </section>

    <section class="card">
      <h2>Deine Tickets (<?= count($tickets) ?>)</h2>
      <?php if (!$tickets): ?>
        <p class="muted">Noch keine Tickets vorhanden.</p>
      <?php endif; ?>
      <?php foreach ($tickets as $t): ?>
        <div style="border-top:1px solid var(--border,#1c2942);padding:12px 0;">
          <div>
            <strong><?= e((string)$t['ticket_number']) ?></strong>
            <span class="badge"><?= e((string)$t['status']) ?></span>
          </div>
          <div><?= e((string)$t['subject']) ?></div>
          <div class="muted"><?= e((string)$t['category']) ?> · <?= e((string)$t['updated_at']) ?></div>
          <?php if (!empty($t['messages'])): ?>
            <div style="margin-top:8px;display:flex;flex-direction:column;gap:6px;">
              <?php foreach ($t['messages'] as $m): ?>
                <div style="padding:8px 10px;border-left:2px solid var(--accent,#e91e78);background:rgba(255,255,255,.02);">
                  <div class="muted"><?= e((string)$m['sender_role']) ?> · <?= e((string)$m['created_at']) ?></div>
                  <div><?= nl2br(e((string)$m['body_text'])) ?></div>
                </div>
              <?php endforeach; ?>
            </div>
          <?php endif; ?>
          <form method="post" style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap;">
            <input type="hidden" name="action" value="reply_ticket">
            <input type="hidden" name="ticket_id" value="<?= e((string)$t['id']) ?>">
            <input type="text" name="message" placeholder="Antwort hinzufügen..." required style="flex:1;min-width:200px;">
            <button class="btn" type="submit">Antworten</button>
          </form>
        </div>
      <?php endforeach; ?>
    </section>
  </div>
</main>
<?php render_footer(); ?>
