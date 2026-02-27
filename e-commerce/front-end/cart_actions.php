<?php
/**
 * Cart Actions – POST handler for add / update / remove
 * Stores cart in $_SESSION['cart'] as an associative array keyed by product id.
 */
session_start();
require_once __DIR__ . '/../back-end/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php');
    exit;
}

$action    = $_POST['action'] ?? '';
$productId = (int)($_POST['product_id'] ?? 0);
$qty       = max(1, (int)($_POST['qty'] ?? 1));

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

switch ($action) {
    case 'add':
        $product = getProduct($productId);
        if (!$product || $product['stock'] <= 0) {
            $_SESSION['flash'] = 'Product not available.';
            break;
        }
        if (isset($_SESSION['cart'][$productId])) {
            $_SESSION['cart'][$productId]['qty'] += $qty;
        } else {
            $_SESSION['cart'][$productId] = [
                'id'    => $product['id'],
                'name'  => $product['name'],
                'price' => $product['price'],
                'image' => $product['image'],
                'qty'   => $qty,
            ];
        }
        // Cap at stock level
        if ($_SESSION['cart'][$productId]['qty'] > $product['stock']) {
            $_SESSION['cart'][$productId]['qty'] = $product['stock'];
        }
        $_SESSION['flash'] = htmlspecialchars($product['name']) . ' added to cart.';
        break;

    case 'update':
        if (isset($_SESSION['cart'][$productId])) {
            $product = getProduct($productId);
            $qty = min($qty, $product['stock']);
            $_SESSION['cart'][$productId]['qty'] = $qty;
        }
        header('Location: cart.php');
        exit;

    case 'remove':
        unset($_SESSION['cart'][$productId]);
        $_SESSION['flash'] = 'Item removed from cart.';
        header('Location: cart.php');
        exit;

    default:
        break;
}

// Redirect back
$ref = $_SERVER['HTTP_REFERER'] ?? 'index.php';
header('Location: ' . $ref);
exit;
