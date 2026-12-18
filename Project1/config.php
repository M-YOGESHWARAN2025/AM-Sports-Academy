<?php
// Database settings. The defaults match a fresh XAMPP install.
// Change them here if your MySQL user, password or port is different.
define('DB_HOST', getenv('AMSA_DB_HOST') ?: 'localhost');
define('DB_PORT', getenv('AMSA_DB_PORT') ?: '3306');
define('DB_NAME', getenv('AMSA_DB_NAME') ?: 'am_sports_academy');
define('DB_USER', getenv('AMSA_DB_USER') ?: 'root');
define('DB_PASS', getenv('AMSA_DB_PASS') ?: '');

// Academy details shown on the site.
define('SITE_NAME', 'AM Sports Academy');
define('SITE_PHONE', '1234567890');
define('SITE_ADDRESS', '123, Sivakasi');

// ---------------------------------------------------------------
// Email to customers when staff approve or reject a request.
// Email stays OFF while SMTP_USER is empty. To turn it on with Gmail:
//   1. In your Google account turn on 2-Step Verification.
//   2. Create an "App password" (Google Account -> Security -> App passwords).
//   3. Put your Gmail address in SMTP_USER and the 16-letter app password in SMTP_PASS.
// ---------------------------------------------------------------
define('SMTP_HOST', getenv('AMSA_SMTP_HOST') ?: 'smtp.gmail.com');
define('SMTP_PORT', (int) (getenv('AMSA_SMTP_PORT') ?: 465));
// 'ssl' (port 465), 'tls' (port 587) or 'none'.
define('SMTP_SECURE', getenv('AMSA_SMTP_SECURE') ?: 'ssl');
define('SMTP_USER', getenv('AMSA_SMTP_USER') ?: '');
define('SMTP_PASS', getenv('AMSA_SMTP_PASS') ?: '');
// Address the emails come from. Leave empty to use SMTP_USER.
define('MAIL_FROM', getenv('AMSA_MAIL_FROM') ?: '');
