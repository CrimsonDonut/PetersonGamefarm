<?php
/**
 * Global app bootstrap — loaded first by anything that needs env vars
 * (DB connection, admin auth, Facebook oEmbed).
 *
 * LOCAL DEV: if includes/local-config.php exists (see
 * includes/local-config.example.php for the template), it's loaded
 * here so getenv() works the same locally as it will on real hosting.
 * On real hosting, just set real environment variables and this file
 * will simply find nothing to load — no code changes needed.
 */

date_default_timezone_set('Asia/Manila');

$gfLocalConfig = __DIR__ . '/../includes/local-config.php';
if (is_file($gfLocalConfig)) {
    require_once $gfLocalConfig;
}
