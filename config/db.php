<?php
/**
 * PostgreSQL connection (PDO).
 *
 * ------------------------------------------------------------------
 * SETUP
 * ------------------------------------------------------------------
 * Set these as real environment variables on your server (or in
 * includes/local-config.php for local dev — see config/config.php):
 *
 *   DB_HOST      default: 127.0.0.1
 *   DB_PORT      default: 5432
 *   DB_NAME      default: peterson_gamefarm
 *   DB_USER      default: postgres
 *   DB_PASS      no default — must be set
 *
 * Then load the schema once:
 *   psql -U your_user -d peterson_gamefarm -f sql/schema.sql
 */

require_once __DIR__ . '/config.php';

function gf_db(): PDO
{
    static $pdo = null;

    if ($pdo !== null) {
        return $pdo;
    }

    $host = getenv('DB_HOST') ?: '127.0.0.1';
    $port = getenv('DB_PORT') ?: '5432';
    $name = getenv('DB_NAME') ?: 'peterson_gamefarm';
    $user = getenv('DB_USER') ?: 'postgres';
    $pass = getenv('DB_PASS') ?: '';

    $dsn = "pgsql:host={$host};port={$port};dbname={$name}";

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);

    return $pdo;
}

/**
 * Wrap a DB call so a connection/query failure degrades gracefully
 * instead of taking down the whole page — used on public pages where
 * showing "nothing yet" beats a fatal error. Admin pages should call
 * gf_db() directly so failures are visible and fixable.
 */
function gf_db_try(callable $fn, $fallback = [])
{
    try {
        return $fn(gf_db());
    } catch (Throwable $e) {
        error_log('[gf_db_try] ' . $e->getMessage());
        return $fallback;
    }
}
