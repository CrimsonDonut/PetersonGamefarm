<?php
/**
 * LOCAL DEV CONFIG — for use with PHP's built-in server (e.g. the
 * "PHP Server" VS Code extension), where there's no easy way to set
 * real environment variables.
 *
 * HOW TO USE:
 * 1. Copy this file to "local-config.php" in the same folder
 *    (includes/local-config.php).
 * 2. Fill in real values below.
 * 3. Never commit local-config.php — it's already in .gitignore.
 *
 * On real hosting later, you won't need this file at all — just set
 * these as actual environment variables on the server and delete it.
 *
 * Generate the password hash with:
 *   php -r "echo password_hash('your-password-here', PASSWORD_DEFAULT), PHP_EOL;"
 */

putenv('ADMIN_PASSWORD_HASH=$2y$12$T6duOJNQ2pseXu4011gHl.W0BqTIIThfjr3JAvcwNSx2afHQqYOJC');

// Optional — only needed for auto-fetched video thumbnails in the admin panel
putenv('FB_APP_ID=');
putenv('FB_APP_SECRET=');

// PostgreSQL connection — fill these in with your local Postgres setup
putenv('DB_HOST=127.0.0.1');
putenv('DB_PORT=5432');
putenv('DB_NAME=peterson_gamefarm');
putenv('DB_USER=postgres');
putenv('DB_PASS=ton0127');
