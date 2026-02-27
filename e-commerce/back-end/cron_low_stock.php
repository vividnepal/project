<?php
/**
 * Cron: Low Stock Alert
 * Schedule: 0 9 * * * php /path/to/back-end/cron_low_stock.php
 *
 * Checks for products below LOW_STOCK_THRESHOLD and emails the admin.
 */
require_once __DIR__ . '/functions.php';

echo "Checking low stock levels...\n";
$sent = check_low_stock_alerts();
echo $sent ? "Alert sent.\n" : "All stock levels OK.\n";
