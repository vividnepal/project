<?php
$pageTitle = 'Checkout';
require_once 'header.php';

$cart = $_SESSION['cart'] ?? [];
if (empty($cart)) {
    header('Location: cart.php');
    exit;
}

$errors  = [];
$success = false;
$orderId = null;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name  = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $addr  = trim($_POST['address'] ?? '');
    $city  = trim($_POST['city'] ?? '');
    $zip   = trim($_POST['zip'] ?? '');

    if ($name === '')  $errors[] = 'Full name is required.';
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $errors[] = 'Valid email is required.';
    if ($addr === '')  $errors[] = 'Address is required.';
    if ($city === '')  $errors[] = 'City is required.';
    if ($zip === '')   $errors[] = 'ZIP code is required.';

    if (empty($errors)) {
        try {
            $user = [
                'name'  => $name,
                'email' => $email,
            ];
            $orderId = createOrder($user, $cart);
            $_SESSION['cart'] = [];
            $success = true;
        } catch (Exception $e) {
            $errors[] = 'Order failed: ' . $e->getMessage();
        }
    }
}

$total = 0;
foreach ($cart as $item) {
    $total += $item['price'] * $item['qty'];
}
?>

<?php if ($success): ?>
    <div class="text-center py-5">
        <i class="bi bi-check-circle-fill text-success" style="font-size:4rem;"></i>
        <h2 class="mt-3">Order Placed Successfully!</h2>
        <p class="lead">Your order ID is <strong>#<?php echo $orderId; ?></strong>.</p>
        <p>A confirmation email has been sent to your email address.</p>
        <a href="index.php" class="btn btn-primary mt-3"><i class="bi bi-arrow-left"></i> Continue Shopping</a>
        <?php if (isLoggedIn()): ?>
            <a href="orders.php" class="btn btn-outline-secondary mt-3"><i class="bi bi-box-seam"></i> View My Orders</a>
        <?php endif; ?>
    </div>
<?php else: ?>

    <?php if ($errors): ?>
        <div class="alert alert-danger">
            <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
        </div>
    <?php endif; ?>

    <h2 class="mb-4"><i class="bi bi-credit-card"></i> Checkout</h2>

    <div class="row g-4">
        <!-- Order summary -->
        <div class="col-lg-5 order-lg-2">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-dark text-white">Order Summary</div>
                <ul class="list-group list-group-flush">
                    <?php foreach ($cart as $item): ?>
                        <li class="list-group-item d-flex justify-content-between">
                            <span><?php echo htmlspecialchars($item['name']); ?> &times; <?php echo $item['qty']; ?></span>
                            <strong>$<?php echo number_format($item['price'] * $item['qty'], 2); ?></strong>
                        </li>
                    <?php endforeach; ?>
                    <li class="list-group-item d-flex justify-content-between fw-bold">
                        <span>Total</span>
                        <span class="price-tag">$<?php echo number_format($total, 2); ?></span>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Billing form -->
        <div class="col-lg-7 order-lg-1">
            <form method="post" novalidate>
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title mb-3">Billing Details</h5>
                        <div class="mb-3">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-control" required
                                   value="<?php echo htmlspecialchars($_POST['name'] ?? ($_SESSION['user_name'] ?? '')); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required
                                   value="<?php echo htmlspecialchars($_POST['email'] ?? ($_SESSION['user_email'] ?? '')); ?>">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Address</label>
                            <input type="text" name="address" class="form-control" required
                                   value="<?php echo htmlspecialchars($_POST['address'] ?? ''); ?>">
                        </div>
                        <div class="row g-3">
                            <div class="col-md-6 mb-3">
                                <label class="form-label">City</label>
                                <input type="text" name="city" class="form-control" required
                                       value="<?php echo htmlspecialchars($_POST['city'] ?? ''); ?>">
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">ZIP Code</label>
                                <input type="text" name="zip" class="form-control" required
                                       value="<?php echo htmlspecialchars($_POST['zip'] ?? ''); ?>">
                            </div>
                        </div>
                        <button type="submit" class="btn btn-success btn-lg w-100">
                            <i class="bi bi-lock"></i> Place Order – $<?php echo number_format($total, 2); ?>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

<?php endif; ?>

<?php require_once 'footer.php'; ?>
