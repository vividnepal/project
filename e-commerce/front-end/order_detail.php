<?php
$pageTitle = 'Order Details';
require_once 'header.php';
requireLogin();

$orderId = (int)($_GET['id'] ?? 0);
$pdo = getPDO();

$stmt = $pdo->prepare('SELECT * FROM orders WHERE id = ? AND user_email = ?');
$stmt->execute([$orderId, $_SESSION['user_email']]);
$order = $stmt->fetch();

if (!$order) {
    echo '<div class="alert alert-danger">Order not found.</div>';
    require_once 'footer.php';
    exit;
}

$stmt = $pdo->prepare('SELECT oi.*, p.name, p.image FROM order_items oi JOIN products p ON oi.product_id = p.id WHERE oi.order_id = ?');
$stmt->execute([$orderId]);
$items = $stmt->fetchAll();
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="orders.php">My Orders</a></li>
        <li class="breadcrumb-item active">Order #<?php echo $order['id']; ?></li>
    </ol>
</nav>

<div class="card shadow-sm mb-4">
    <div class="card-header bg-dark text-white d-flex justify-content-between">
        <span>Order #<?php echo $order['id']; ?></span>
        <span class="badge status-<?php echo $order['status']; ?>"><?php echo ucfirst($order['status']); ?></span>
    </div>
    <div class="card-body">
        <p><strong>Date:</strong> <?php echo date('M d, Y H:i', strtotime($order['created_at'])); ?></p>
        <p><strong>Name:</strong> <?php echo htmlspecialchars($order['user_name']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($order['user_email']); ?></p>
    </div>
</div>

<div class="table-responsive">
    <table class="table align-middle cart-table">
        <thead class="table-dark">
            <tr><th>Product</th><th>Price</th><th>Qty</th><th>Subtotal</th></tr>
        </thead>
        <tbody>
            <?php foreach ($items as $it): ?>
                <tr>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <img src="<?php echo htmlspecialchars($it['image']); ?>" alt="">
                            <?php echo htmlspecialchars($it['name']); ?>
                        </div>
                    </td>
                    <td>$<?php echo number_format($it['price'], 2); ?></td>
                    <td><?php echo $it['qty']; ?></td>
                    <td class="fw-bold">$<?php echo number_format($it['price'] * $it['qty'], 2); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" class="text-end fw-bold">Total:</td>
                <td class="fw-bold price-tag">$<?php echo number_format($order['total'], 2); ?></td>
            </tr>
        </tfoot>
    </table>
</div>

<?php require_once 'footer.php'; ?>
