<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

if (is_file(__DIR__ . '/auth.php')) {
    require_once __DIR__ . '/auth.php';
}

if (session_status() !== PHP_SESSION_ACTIVE && !headers_sent()) {
    @session_start();
}

if (!function_exists('current_user')) {
    function current_user(): ?array
    {
        if (isset($_SESSION['user']) && is_array($_SESSION['user'])) {
            return $_SESSION['user'];
        }
        if (isset($_SESSION['auth_user']) && is_array($_SESSION['auth_user'])) {
            return $_SESSION['auth_user'];
        }
        if (!empty($_SESSION['brain_user_id']) || !empty($_SESSION['user_id'])) {
            return [
                'id' => $_SESSION['user_id'] ?? $_SESSION['brain_user_id'],
                'brain_user_id' => $_SESSION['brain_user_id'] ?? $_SESSION['user_id'],
                'email' => (string)($_SESSION['user_email'] ?? $_SESSION['email'] ?? ''),
                'display_name' => (string)($_SESSION['display_name'] ?? $_SESSION['name'] ?? 'Konto'),
                'role' => (string)($_SESSION['role'] ?? 'customer'),
            ];
        }
        return null;
    }
}

if (!function_exists('csrf_token')) {
    function csrf_token(): string
    {
        if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf_token'];
    }
}

if (!function_exists('verify_csrf')) {
    function verify_csrf(?string $token): bool
    {
        $expected = $_SESSION['csrf_token'] ?? '';
        if (!is_string($expected) || $expected === '' || !is_string($token) || $token === '') {
            return false;
        }
        return hash_equals($expected, $token);
    }
}

function render_header(string $title = 'synapsLABS'): void
{
    $user = current_user();
    $role = is_array($user) ? (string)($user['role'] ?? 'customer') : '';
    $userName = is_array($user) ? (string)($user['display_name'] ?? $user['name'] ?? $user['email'] ?? 'Konto') : '';
    ?>
<!DOCTYPE html>
<html lang="de">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= e($title) ?></title>
  <link rel="stylesheet" href="/assets/css/style.css?v=1798194688">
</head>
<body class="synaps-body">
  <header class="topbar" id="top">
    <div class="wrap topbar-inner">
      <a class="brand" href="/">synaps<span>LABS</span></a>
      <nav class="nav" aria-label="Hauptnavigation">
        <a href="/software/">Software</a>
        <a href="/samples/">Samples</a>
        <a href="/shader/">Shader</a>
        <a href="/audio/">Audio</a>
        <a href="/eurorack/">Eurorack</a>
        <a href="/about/">Über uns</a>
        <a href="https://github.com/hanebuechenes" target="_blank" rel="noopener">GitHub</a>
        <?php if ($user): ?>
          <a href="/support/">Tickets</a>
          <a href="/account/">Orders</a>
          <a href="/account/logout.php">Logout</a>
          <?php if ($role === 'admin'): ?>
            <a href="/account/admin.php">Admin</a>
          <?php endif; ?>
          <a class="nav-pill" href="/account/"><?= e($userName !== '' ? $userName : 'Konto') ?></a>
        <?php else: ?>
          <a href="/account/">Login</a>
        <?php endif; ?>
      </nav>
    </div>
  </header>
  <div class="page-content-shell">
<?php
}

function render_footer(): void
{
    ?>
  </div>
  <footer class="footer" id="footer">
    <div class="wrap footer-inner">
      <div class="footer-brand">
        <strong>synapsLABS</strong>
        <span class="muted">Software · Samples · Shader · Audio · Eurorack</span>
      </div>
      <nav class="footer-nav" aria-label="Footer-Navigation">
        <a href="/software/">Software</a>
        <a href="/samples/">Samples</a>
        <a href="/shader/">Shader</a>
        <a href="/audio/">Audio</a>
        <a href="/eurorack/">Eurorack</a>
        <a href="/about/">Über uns</a>
        <a href="/account/">Konto</a>
      </nav>
    </div>
  </footer>
  <script src="/assets/js/synaps-audio-player.js?v=1798193503" defer></script>
</body>
</html>
<?php
}
