<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/config.php';

// Simple email helper using PHP mail(). Replace with PHPMailer if needed.
function send_email($to, $subject, $messageHtml)
{
    $boundary = uniqid('np');
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "From: " . EMAIL_FROM_NAME . " <" . EMAIL_FROM . ">\r\n";
    $headers .= "Content-Type: multipart/alternative;boundary=" . $boundary . "\r\n";

    // plain-text fallback
    $messageText = strip_tags(str_replace(['<br>', '<br/>', "\n"], "\n", $messageHtml));

    $body = "--" . $boundary . "\r\n";
    $body .= "Content-Type: text/plain; charset=UTF-8\r\n\r\n";
    $body .= $messageText . "\r\n\r\n";
    $body .= "--" . $boundary . "\r\n";
    $body .= "Content-Type: text/html; charset=UTF-8\r\n\r\n";
    $body .= $messageHtml . "\r\n\r\n";
    $body .= "--" . $boundary . "--";

    return mail($to, $subject, $body, $headers);
}

function getProducts()
{
    $pdo = getPDO();
    $stmt = $pdo->query('SELECT * FROM products ORDER BY id DESC');
    return $stmt->fetchAll();
}

function getProduct($id)
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM products WHERE id = ?');
    $stmt->execute([$id]);
    return $stmt->fetch();
}

function createOrder($user, $cart)
{
    $pdo = getPDO();
    $pdo->beginTransaction();
    try {
        $userId = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null;
        $stmt = $pdo->prepare('INSERT INTO orders (user_id, user_name, user_email, total, created_at) VALUES (?, ?, ?, ?, NOW())');
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }
        $stmt->execute([$userId, $user['name'], $user['email'], $total]);
        $orderId = $pdo->lastInsertId();

        $stmtItem = $pdo->prepare('INSERT INTO order_items (order_id, product_id, price, qty) VALUES (?, ?, ?, ?)');
        $stmtUpdate = $pdo->prepare('UPDATE products SET stock = stock - ? WHERE id = ?');
        foreach ($cart as $item) {
            $stmtItem->execute([$orderId, $item['id'], $item['price'], $item['qty']]);
            $stmtUpdate->execute([$item['qty'], $item['id']]);
        }

        $pdo->commit();

        // Automations: send order confirmation email to customer & admin
        $subject = "Order #" . $orderId . " confirmation";
        $msg = "<h3>Thank you for your order</h3>";
        $msg .= "<p>Order ID: " . $orderId . "</p>";
        $msg .= "<p>Total: $" . number_format($total, 2) . "</p>";
        send_email($user['email'], $subject, $msg);
        send_email(ADMIN_EMAIL, "New order #".$orderId, $msg);

        // Check low-stock and send alert(s)
        check_low_stock_alerts();

        return $orderId;
    } catch (Exception $e) {
        $pdo->rollBack();
        throw $e;
    }
}

function check_low_stock_alerts()
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM products WHERE stock <= ?');
    $stmt->execute([LOW_STOCK_THRESHOLD]);
    $rows = $stmt->fetchAll();
    if ($rows) {
        $html = "<h3>Low stock alert</h3><ul>";
        foreach ($rows as $r) {
            $html .= "<li>" . htmlspecialchars($r['name']) . " - stock: " . $r['stock'] . "</li>";
        }
        $html .= "</ul>";
        send_email(ADMIN_EMAIL, 'Low stock alert', $html);
        return true;
    }
    return false;
}

function send_daily_sales_report()
{
    $pdo = getPDO();
    // sales for last 24 hours
    $stmt = $pdo->prepare('SELECT COUNT(*) as orders_count, SUM(total) as revenue FROM orders WHERE created_at >= (NOW() - INTERVAL 1 DAY)');
    $stmt->execute();
    $row = $stmt->fetch();

    $html = "<h3>Daily Sales Report</h3>";
    $html .= "<p>Orders: " . ($row['orders_count'] ?: 0) . "</p>";
    $html .= "<p>Revenue: $" . number_format($row['revenue'] ?: 0, 2) . "</p>";
    send_email(ADMIN_EMAIL, 'Daily Sales Report', $html);
}

function createPasswordReset($email)
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id, name FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if (!$user) return false;

    $token = bin2hex(random_bytes(16));
    $stmt = $pdo->prepare('UPDATE users SET reset_token = ?, reset_expires = (NOW() + INTERVAL 1 HOUR) WHERE id = ?');
    $stmt->execute([$token, $user['id']]);

    $link = BASE_URL . '/front-end/password_reset.php?token=' . $token;
    $html = "<p>Hello " . htmlspecialchars($user['name']) . ",</p>";
    $html .= "<p>Click to reset your password: <a href=\"" . $link . "\">Reset password</a></p>";
    send_email($email, 'Password reset', $html);
    return true;
}

function resetPassword($token, $newPassword)
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT id FROM users WHERE reset_token = ? AND reset_expires >= NOW()');
    $stmt->execute([$token]);
    $user = $stmt->fetch();
    if (!$user) return false;

    $hash = password_hash($newPassword, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?');
    $stmt->execute([$hash, $user['id']]);
    return true;
}

?>
