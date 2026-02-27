<?php
$pageTitle = 'Shopping Cart';
require_once 'header.php';

$cart  = $_SESSION['cart'] ?? [];
$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<?php if (isset($_SESSION['flash'])): ?>
    <div class="alert alert-success alert-dismissible fade show">
        <?php echo $_SESSION['flash']; unset($_SESSION['flash']); ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
<?php endif; ?>

<h2 class="mb-4"><i class="bi bi-cart3"></i> Shopping Cart</h2>

<?php if (empty($cart)): ?>
    <div class="alert alert-info">Your cart is Empty. <a href="index.php">Continue shopping</a>.</div>
<?php else: ?>
    <div class="table-responsive">
        <table class="table align-middle cart-table">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Price</th>
                    <th style="width:130px">Qty</th>
                    <th>Subtotal</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($cart as $item): ?>
                    <tr>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <img src="<?php echo htmlspecialchars($item['image']); ?>" alt="">
                                <a href="product.php?id=<?php echo $item['id']; ?>" class="text-decoration-none"><?php echo htmlspecialchars($item['name']); ?></a>
                            </div>
                        </td>
                        <td>$<?php echo number_format($item['price'], 2); ?></td>
                        <td>
                            <form action="cart_actions.php" method="post" class="d-flex gap-1">
                                <input type="hidden" name="action" value="update">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <input type="number" name="qty" value="<?php echo $item['qty']; ?>" min="1" class="form-control form-control-sm qty-input">
                                <button class="btn btn-sm btn-outline-secondary"><i class="bi bi-arrow-repeat"></i></button>
                            </form>
                        </td>
                        <td class="fw-bold">$<?php echo number_format($item['price'] * $item['qty'], 2); ?></td>
                        <td>
                            <form action="cart_actions.php" method="post">
                                <input type="hidden" name="action" value="remove">
                                <input type="hidden" name="product_id" value="<?php echo $item['id']; ?>">
                                <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="3" class="text-end fw-bold">Total:</td>
                    <td class="fw-bold price-tag">$<?php echo number_format($total, 2); ?></td>
                    <td></td>
                </tr>
            </tfoot>
        </table>
    </div>

    <div class="d-flex justify-content-between">
        <a href="index.php" class="btn btn-outline-secondary"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
        <a href="checkout.php" class="btn btn-success btn-lg"><i class="bi bi-credit-card"></i> Checkout</a>
    </div>
<?php endif; ?>

<?php require_once 'footer.php'; ?>
