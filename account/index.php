<?php
declare(strict_types=1);

require_once __DIR__ . '/../assets/layout.php';
require_once __DIR__ . '/../../private/lib/support_client.php';

$loginError = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST' && (string)($_POST['action'] ?? '') === 'login') {
    $email = trim((string)($_POST['email'] ?? ''));
    $pass  = (string)($_POST['password'] ?? '');

    if ($email === '' || $pass === '') {
        $loginError = 'Bitte E-Mail und Passwort eingeben.';
    } else {
        $brainOk = false;
        if (function_exists('synaps_brain_post_signed')) {
            $res = synaps_brain_post_signed('/v1/auth/login', [
                'identifier' => $email,
                'password'   => $pass,
            ]);
            $b = $res['data'] ?? [];
            if ($res['ok'] && !empty($b['session_token'])) {
                session_regenerate_id(true);
                $_SESSION['brain_token'] = (string)$b['session_token'];
                $_SESSION['brain_user']  = is_array($b['user'] ?? null) ? $b['user'] : ['email' => $email];
                $brainOk = true;
            }
        }

        if (!$brainOk && function_exists('db')) {
            $stmt = db()->prepare('SELECT id, email, display_name, role, password_hash FROM users WHERE email = :email LIMIT 1');
            $stmt->execute([':email' => $email]);
            $row = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($row && password_verify($pass, (string)$row['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['user_id'] = (int)$row['id'];
                $_SESSION['brain_user'] = [
                    'id'       => (string)$row['id'],
                    'email'    => (string)$row['email'],
                    'username' => (string)($row['display_name'] ?? $row['email']),
                    'role'     => (string)($row['role'] ?? 'customer'),
                ];
                $brainOk = true;
            }
        }

        if ($brainOk) {
            header('Location: /account/?login=1', true, 302);
            exit;
        }
        $loginError = 'Login fehlgeschlagen. Zugangsdaten prüfen.';
    }
}

$user = current_user();
if (!$user && !empty($_SESSION['brain_token']) && is_array($_SESSION['brain_user'] ?? null)) {
    $user = [
        'id'           => (string)($_SESSION['brain_user']['id'] ?? ''),
        'email'        => (string)($_SESSION['brain_user']['email'] ?? ''),
        'display_name' => (string)($_SESSION['brain_user']['username'] ?? $_SESSION['brain_user']['email'] ?? ''),
        'role'         => (string)($_SESSION['brain_user']['role'] ?? 'customer'),
    ];
}

if (!$user || empty($user['id'])) {
    http_response_code($loginError ? 401 : 200);
    render_header('synapsLABS — Login');
    ?>
    <main class="wrap">
      <section class="card" style="max-width:480px;margin:0 auto;">
        <h1>Login</h1>
        <p class="muted">Melde dich mit deinem synapsLABS-Account an.</p>
        <?php if ($loginError): ?>
          <p style="color:#fca5a5;margin:10px 0;"><?= e($loginError) ?></p>
        <?php endif; ?>
        <form method="post" style="display:flex;flex-direction:column;gap:12px;margin-top:14px;">
          <input type="hidden" name="action" value="login">
          <label class="muted">E-Mail
            <input type="email" name="email" required autocomplete="email" value="<?= e((string)($_POST['email'] ?? 'mail@synapslabs.de')) ?>" style="width:100%;margin-top:4px;">
          </label>
          <label class="muted">Passwort
            <input type="password" name="password" required autocomplete="current-password" style="width:100%;margin-top:4px;">
          </label>
          <button class="btn" type="submit">Einloggen</button>
        </form>
      </section>
    </main>
    <?php
    render_footer();
    exit;
}

$overview = synaps_account_overview((string)$user['id']);
$data     = $overview['ok'] ? ($overview['data'] ?? []) : [];
$profile  = is_array($data['profile'] ?? null) ? $data['profile'] : [];
$orders   = $data['orders'] ?? [];
$tickets  = $data['tickets'] ?? [];

$email   = (string)($profile['email'] ?? $user['email'] ?? '—');
$name    = (string)($profile['display_name'] ?? $user['display_name'] ?? '—');
$company = (string)($profile['company_name'] ?? '—');
$country = (string)($profile['country_code'] ?? '—');
$vat     = (string)($profile['vat_id'] ?? '—');
$role    = (string)($profile['role'] ?? $user['role'] ?? 'customer');
$isAdmin = function_exists('is_admin_user') ? is_admin_user($user) : false;

render_header('synapsLABS — Konto');
?>
<main class="wrap">
  <div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin-bottom:20px;">
    <h1 style="margin:0;">Konto &amp; Downloads</h1>
    <div style="display:flex;gap:10px;flex-wrap:wrap;">
      <form method="post" action="/account/logout.php" style="margin:0;">
        <button class="btn secondary" type="submit">Logout</button>
      </form>
      <a class="btn" href="/support/">Support &amp; Tickets (<?= count($tickets) ?>)</a>
      <?php if ($isAdmin): ?>
        <a class="btn secondary" href="/admin/tickets.php">Admin Tickets</a>
        <a class="btn secondary" href="/account/admin.php">Bestellungen Admin</a>
      <?php endif; ?>
    </div>
  </div>

  <div class="grid-3" style="display:grid;grid-template-columns:340px 1fr;gap:20px;align-items:start;">
    <section class="card">
      <h2>Kontaktdaten &amp; Profil</h2>
      <dl class="kv" style="display:grid;grid-template-columns:120px 1fr;gap:7px 12px;margin:0;">
        <dt class="muted">User-ID</dt><dd style="margin:0;word-break:break-word;"><?= e((string)$user['id']) ?></dd>
        <dt class="muted">E-Mail</dt><dd style="margin:0;word-break:break-word;"><?= e($email) ?></dd>
        <dt class="muted">Name</dt><dd style="margin:0;"><?= e($name) ?></dd>
        <dt class="muted">Firma</dt><dd style="margin:0;"><?= e($company) ?></dd>
        <dt class="muted">Land / USt-ID</dt><dd style="margin:0;"><?= e($country . ' / ' . $vat) ?></dd>
        <dt class="muted">Rolle</dt><dd style="margin:0;"><span class="badge"><?= e($role) ?></span></dd>
      </dl>
    </section>

    <section class="card">
      <h2>Bestellungen &amp; Downloads (<?= count($orders) ?>)</h2>
      <?php if (!$orders): ?>
        <p class="muted">Noch keine Bestellungen vorhanden.</p>
      <?php endif; ?>
      <?php foreach ($orders as $o): ?>
        <div style="border-top:1px solid var(--border,#1c2942);padding:12px 0;">
          <div>
            <strong><?= e((string)$o['order_number']) ?></strong>
            <span class="badge"><?= e((string)$o['status']) ?></span>
            <span class="muted"><?= number_format(((int)$o['total_cents']) / 100, 2, ',', '.') ?> <?= e((string)$o['currency']) ?></span>
          </div>
          <?php foreach (($o['items'] ?? []) as $it): ?>
            <div style="margin-top:6px;">
              <?= e((string)$it['title']) ?>
              <span class="muted">(<?= (int)$it['download_count'] ?>/<?= (int)$it['max_downloads'] ?>)</span>
              <?php if (($o['status'] ?? '') === 'paid' && !empty($it['download_token'])): ?>
                — <a href="/downloads/download.php?token=<?= urlencode((string)$it['download_token']) ?>">Download</a>
              <?php endif; ?>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endforeach; ?>
    </section>
  </div>
</main>
<?php render_footer(); ?>
