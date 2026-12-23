<?php
declare(strict_types=1);

require_once __DIR__ . '/../assets/layout.php';
require_once __DIR__ . '/../../private/lib/support_client.php';

$user = current_user();
$isAdmin = function_exists('is_admin_user') ? is_admin_user($user) : false;
if (!$user || !$isAdmin) {
    http_response_code(403);
    render_header('synapsLABS — Kein Zugriff');
    echo '<main class="wrap"><section class="card"><h1>Kein Admin-Zugriff</h1><p class="muted">Nur für freigeschaltete Admin-Konten.</p></section></main>';
    render_footer();
    exit;
}

$flash = null;
$error = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action   = (string)($_POST['action'] ?? '');
    $ticketId = trim((string)($_POST['ticket_id'] ?? ''));
    if ($action === 'set_status' && $ticketId !== '') {
        $status = (string)($_POST['status'] ?? 'open');
        $res = synaps_ticket_set_status($ticketId, $status, (string)($user['id'] ?? ''));
        $flash = $res['ok'] ? "Status auf {$status} gesetzt." : 'Statuswechsel fehlgeschlagen.';
    } elseif ($action === 'staff_reply' && $ticketId !== '') {
        $msg          = trim((string)($_POST['message'] ?? ''));
        $customerMail = trim((string)($_POST['customer_email'] ?? ''));
        $tktNum       = trim((string)($_POST['ticket_number'] ?? ''));
        if ($msg !== '') {
            $res = synaps_ticket_reply($ticketId, 'staff', (string)($user['id'] ?? ''), $msg);
            if ($res['ok']) {
                $flash = 'Staff-Antwort gespeichert.';
                if ($customerMail !== '' && filter_var($customerMail, FILTER_VALIDATE_EMAIL) && function_exists('synaps_send_mail')) {
                    synaps_send_mail(
                        $customerMail,
                        "[synapsLABS Support] Antwort zu {$tktNum}",
                        "Es gibt eine neue Antwort zu deinem Ticket {$tktNum}:\n\n{$msg}\n\nhttps://synapslabs.de/support/\n"
                    );
                }
            } else {
                $error = 'Antwort fehlgeschlagen.';
            }
        }
    }
}

$filter  = (string)($_GET['status'] ?? '');
$resList = synaps_admin_tickets($filter !== '' ? $filter : null);
$tickets = $resList['ok'] ? ($resList['data']['tickets'] ?? []) : [];

render_header('synapsLABS — Admin Tickets');
?>
<main class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;"><h1 style="margin:0;">Admin Tickets</h1><a class="btn secondary" href="/account/admin.php">Bestellungen Admin</a></div>
  <?php if ($flash): ?><section class="card"><p><?= e($flash) ?></p></section><?php endif; ?>
  <?php if ($error): ?><section class="card"><p class="muted"><?= e($error) ?></p></section><?php endif; ?>

  <section class="card" style="margin-bottom:16px;">
    <div style="display:flex;gap:8px;flex-wrap:wrap;">
      <?php foreach (['' => 'Alle', 'open' => 'Open', 'pending' => 'Pending', 'resolved' => 'Resolved', 'closed' => 'Closed'] as $k => $lbl): ?>
        <a class="btn <?= $filter === $k ? '' : 'secondary' ?>" href="/admin/tickets.php<?= $k ? '?status=' . urlencode($k) : '' ?>"><?= $lbl ?></a>
      <?php endforeach; ?>
    </div>
  </section>

  <?php if (!$tickets): ?>
    <section class="card"><p class="muted">Keine Tickets für diesen Filter.</p></section>
  <?php endif; ?>

  <?php foreach ($tickets as $t): ?>
    <section class="card" style="margin-bottom:16px;">
      <div style="display:flex;justify-content:space-between;gap:12px;flex-wrap:wrap;">
        <div>
          <strong><?= e((string)$t['ticket_number']) ?></strong>
          <span class="badge"><?= e((string)$t['status']) ?></span>
          — <?= e((string)$t['subject']) ?>
        </div>
        <div class="muted"><?= e((string)($t['email'] ?: 'kein Mail')) ?> · prio: <?= e((string)$t['priority']) ?></div>
      </div>

      <?php if (!empty($t['messages'])): ?>
        <div style="margin-top:10px;display:flex;flex-direction:column;gap:6px;">
          <?php foreach ($t['messages'] as $m): ?>
            <div style="padding:8px 10px;border-left:2px solid var(--accent,#e91e78);background:rgba(255,255,255,.02);">
              <div class="muted"><?= e((string)$m['sender_role']) ?> · <?= e((string)$m['created_at']) ?></div>
              <div><?= nl2br(e((string)$m['body_text'])) ?></div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>

      <form method="post" style="display:flex;gap:8px;margin-top:10px;flex-wrap:wrap;align-items:center;">
        <input type="hidden" name="action" value="set_status">
        <input type="hidden" name="ticket_id" value="<?= e((string)$t['id']) ?>">
        <select name="status">
          <?php foreach (['open', 'pending', 'resolved', 'closed'] as $st): ?>
            <option value="<?= $st ?>" <?= ($t['status'] ?? '') === $st ? 'selected' : '' ?>><?= $st ?></option>
          <?php endforeach; ?>
        </select>
        <button class="btn secondary" type="submit">Status setzen</button>
      </form>

      <form method="post" style="display:flex;gap:8px;margin-top:8px;flex-wrap:wrap;">
        <input type="hidden" name="action" value="staff_reply">
        <input type="hidden" name="ticket_id" value="<?= e((string)$t['id']) ?>">
        <input type="hidden" name="ticket_number" value="<?= e((string)$t['ticket_number']) ?>">
        <input type="hidden" name="customer_email" value="<?= e((string)($t['email'] ?? '')) ?>">
        <input type="text" name="message" placeholder="Staff-Antwort an Kunde..." required style="flex:1;min-width:240px;">
        <button class="btn" type="submit">Antworten &amp; senden</button>
      </form>
    </section>
  <?php endforeach; ?>
</main>
<?php render_footer(); ?>
