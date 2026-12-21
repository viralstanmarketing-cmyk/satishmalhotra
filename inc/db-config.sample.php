<?php
// Copy to inc/db-config.php and fill in. inc/db-config.php is git-ignored and must never be published.
define('DB_HOST', 'localhost');
define('DB_NAME', 'u000000000_dbname');
define('DB_USER', 'u000000000_dbuser');
define('DB_PASS', 'change-me');
define('ADMIN_USER', 'admin');
// generate: php -r "echo password_hash('your-password', PASSWORD_DEFAULT);"
define('ADMIN_HASH', '');
