<?php
/**
 * Minimal password gate for the admin video manager.
 *
 * Set an admin password by generating a bcrypt hash once, on your own
 * machine or server (never store a plaintext password):
 *
 *   php -r "echo password_hash('your-password-here', PASSWORD_DEFAULT), PHP_EOL;"
 *
 * Then set the printed hash as the ADMIN_PASSWORD_HASH environment
 * variable on your server.
 *
 * LOCAL DEV NOTE: if you're running PHP's built-in server (e.g. the
 * "PHP Server" VS Code extension) rather than a real host, there's no
 * easy way to set real environment variables. In that case, copy
 * includes/local-config.example.php to includes/local-config.php,
 * fill in your values there, and it'll be picked up automatically —
 * see local-config.example.php for details.
 */

require_once __DIR__ . '/../config/config.php';

define('ADMIN_PASSWORD_HASH', getenv('ADMIN_PASSWORD_HASH') ?: '');

function gf_admin_is_logged_in(): bool
{
    return !empty($_SESSION['gf_admin']);
}

function gf_admin_require_login(): void
{
    if (!gf_admin_is_logged_in()) {
        header('Location: login.php');
        exit;
    }
}

function gf_admin_attempt_login(string $password): bool
{
    if (ADMIN_PASSWORD_HASH === '') {
        return false; // not configured yet — refuse rather than fail open
    }
    if (password_verify($password, ADMIN_PASSWORD_HASH)) {
        session_regenerate_id(true);
        $_SESSION['gf_admin'] = true;
        return true;
    }
    return false;
}

function gf_admin_logout(): void
{
    $_SESSION = [];
    session_destroy();
}

/** Basic CSRF protection for the add/delete forms. */
function gf_csrf_token(): string
{
    if (empty($_SESSION['gf_csrf'])) {
        $_SESSION['gf_csrf'] = bin2hex(random_bytes(16));
    }
    return $_SESSION['gf_csrf'];
}

function gf_csrf_check(string $token): bool
{
    return !empty($_SESSION['gf_csrf']) && hash_equals($_SESSION['gf_csrf'], $token);
}
