<?php
/**
 * Cron: Daily Sales Report
 * Schedule: 0 8 * * * php /path/to/back-end/cron_daily_report.php
 *
 * Sends a summary of orders and revenue from the last 24 hours to the admin.
 */
require_once __DIR__ . '/functions.php';

echo "Sending daily sales report...\n";
send_daily_sales_report();
echo "Done.\n";
