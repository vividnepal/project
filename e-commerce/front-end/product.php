<?php
if (!isset($_GET['id'])) { header('Location: index.php'); exit; }
$productId = (int)$_GET['id'];

require_once __DIR__ . '/../back-end/functions.php';
$product = getProduct($productId);
if (!$product) { header('Location: index.php'); exit; }

$pageTitle = $product['name'];
require_once 'header.php';
?>

<nav aria-label="breadcrumb">
    <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="index.php">Home</a></li>
        <li class="breadcrumb-item active"><?php echo htmlspecialchars($product['name']); ?></li>
    </ol>
</nav>

<div class="row g-4">
    <!-- Product Image -->
    <div class="col-md-6">
        <div class="product-detail-img shadow">
            <img src="<?php echo htmlspecialchars($product['image']); ?>" class="img-fluid" alt="<?php echo htmlspecialchars($product['name']); ?>">
        </div>
    </div>

    <!-- Product Info -->
    <div class="col-md-6">
        <h2><?php echo htmlspecialchars($product['name']); ?></h2>
        <p class="text-muted"><?php echo nl2br(htmlspecialchars($product['description'])); ?></p>

        <h3 class="price-tag mb-3">$<?php echo number_format($product['price'], 2); ?></h3>

        <?php if ($product['stock'] <= 0): ?>
            <div class="alert alert-danger"><i class="bi bi-x-circle"></i> Out of stock</div>
        <?php else: ?>
            <?php if ($product['stock'] <= LOW_STOCK_THRESHOLD): ?>
                <div class="alert alert-warning"><i class="bi bi-exclamation-triangle"></i> Only <?php echo $product['stock']; ?> left in stock!</div>
            <?php else: ?>
                <p class="text-success"><i class="bi bi-check-circle"></i> In stock (<?php echo $product['stock']; ?> available)</p>
            <?php endif; ?>

            <form action="cart_actions.php" method="post" class="mt-3">
                <input type="hidden" name="action" value="add">
                <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">
                <div class="row g-2 align-items-end">
                    <div class="col-auto">
                        <label class="form-label">Qty</label>
                        <input type="number" name="qty" value="1" min="1" max="<?php echo $product['stock']; ?>" class="form-control" style="width:80px;">
                    </div>
                    <div class="col-auto">
                        <button class="btn btn-primary btn-lg"><i class="bi bi-cart-plus"></i> Add to Cart</button>
                    </div>
                </div>
            </form>
        <?php endif; ?>
    </div>
</div>

<?php require_once 'footer.php'; ?>
