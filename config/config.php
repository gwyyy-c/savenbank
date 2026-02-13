<?php
// Database Configuration
define('DB_HOST', 'localhost:3309');
define('DB_NAME', 'free_money_db');
define('DB_USER', 'root');
define('DB_PASS', '');

// Application Configuration
define('SITE_URL', 'http://localhost/forms/');
define('VERIFICATION_TOKEN_LENGTH', 32);
define('TOKEN_EXPIRY_HOURS', 24);

// Email Configuration
define('SITE_EMAIL', 'noreply@savenbank.ph');
define('SITE_NAME', 'SAVEnBank PH');

// Security Configuration
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds
define('PASSWORD_MIN_LENGTH', 12);
define('PASSWORD_HASH_ALGO', PASSWORD_DEFAULT);
?>
  