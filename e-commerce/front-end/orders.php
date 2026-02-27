<?php
$pageTitle = 'My Orders';
require_once 'header.php';
requireLogin();

$pdo  = getPDO();
$stmt = $pdo->prepare('SELECT * FROM orders WHERE user_email = ? ORDER BY created_at DESC');
$stmt->execute([$_SESSION['user_email']]);
$orders = $stmt->fetchAll();
?>

<h2 class="mb-4"><i class="bi bi-box-seam"></i> My Orders</h2>

<?php if (empty($orders)): ?>
    <div class="alert alert-info">You have no orders yet. <a href="index.php">Start shopping</a>.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Order #</th>
                    <th>Date</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($orders as $o): ?>
                    <tr>
                        <td><strong>#<?php echo $o['id']; ?></strong></td>
                        <td><?php echo date('M d, Y H:i', strtotime($o['created_at'])); ?></td>
                        <td>$<?php echo number_format($o['total'], 2); ?></td>
                        <td>
                            <span class="badge status-<?php echo $o['status']; ?>"><?php echo ucfirst($o['status']); ?></span>
                        </td>
                        <td>
                            <a href="order_detail.php?id=<?php echo $o['id']; ?>" class="btn btn-sm btn-outline-primary">View</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>
