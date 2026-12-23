<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';

function csrf_token(): string
{
    if (empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function verify_csrf(?string $token): bool
{
    if (!is_string($token) || empty($_SESSION['csrf_token']) || !is_string($_SESSION['csrf_token'])) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

function current_user(): ?array
{
    static $cached = false;
    if ($cached !== false) {
        return $cached;
    }
    if (empty($_SESSION['user_id'])) {
        if (!empty($_SESSION['brain_token']) && is_array($_SESSION['brain_user'] ?? null)) {
            $bu = $_SESSION['brain_user'];
            $cached = [
                'id'           => (string)($bu['id'] ?? ''),
                'email'        => (string)($bu['email'] ?? ''),
                'display_name' => (string)($bu['username'] ?? $bu['email'] ?? 'Account'),
                'company'      => '',
                'street'       => '',
                'postal_code'  => '',
                'city'         => '',
                'country'      => 'DE',
                'created_at'   => '',
            ];
            return $cached;
        }
        $cached = null;
        return null;
    }
    $stmt = db()->prepare('
        SELECT id, email, display_name, company, street, postal_code, city, country, created_at
        FROM users
        WHERE id = :id
        LIMIT 1
    ');
    $stmt->execute([':id' => (int)$_SESSION['user_id']]);
    $user = $stmt->fetch();
    $cached = $user ?: null;
    if ($cached === null) {
        unset($_SESSION['user_id']);
    }
    return $cached;
}

function format_eur(int $cents): string
{
    return number_format($cents / 100, 2, ',', '.') . ' EUR';
}

function is_admin_user(?array $user): bool
{
    if (!$user || empty($user['email'])) {
        return false;
    }
    $cfgFile = '/var/www/synapslabs.de/private/config/admin.php';
    if (!is_file($cfgFile)) {
        return false;
    }
    $cfg = require $cfgFile;
    $admins = array_map(
        static fn($v): string => strtolower(trim((string)$v)),
        is_array($cfg['admin_emails'] ?? null) ? $cfg['admin_emails'] : []
    );
    return in_array(strtolower(trim((string)$user['email'])), $admins, true);
}
