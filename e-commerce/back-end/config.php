<?php
// DB and email configuration - update these values for your environment
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'ecommerce');
define('DB_USER', 'root');
define('DB_PASS', '');

// From email for outgoing messages
define('EMAIL_FROM', 'no-reply@example.com');
define('EMAIL_FROM_NAME', 'E-Commerce Demo');

// Admin email to receive alerts and reports
define('ADMIN_EMAIL', 'admin@example.com');

// Low stock threshold
define('LOW_STOCK_THRESHOLD', 5);

// Base URL for links in emails (adjust to your local dev URL)
define('BASE_URL', 'http://localhost:8000');

// You may configure SMTP here if you prefer to use an SMTP library later.
// For now the app uses PHP mail().

?>
