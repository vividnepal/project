<?php
$pageTitle = 'Forgot Password';
require_once 'header.php';

$sent   = false;
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    } else {
        // Always show success to avoid email enumeration
        createPasswordReset($email);
        $sent = true;
    }
}
?>

<div class="auth-card">
    <div class="card shadow">
        <div class="card-body p-4">
            <h3 class="card-title text-center mb-4"><i class="bi bi-key"></i> Forgot Password</h3>

            <?php if ($sent): ?>
                <div class="alert alert-success">
                    If an account with that email exists, a password reset link has been sent.
                </div>
                <a href="login.php" class="btn btn-outline-primary w-100">Back to Login</a>
            <?php else: ?>

                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
                    </div>
                <?php endif; ?>

                <p class="text-muted">Enter your email and we'll send you a link to reset your password.</p>
                <form method="post" novalidate>
                    <div class="mb-3">
                        <label class="form-label">Email address</label>
                        <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                    </div>
                    <button type="submit" class="btn btn-primary w-100"><i class="bi bi-envelope"></i> Send Reset Link</button>
                </form>
                <p class="text-center mt-3 mb-0"><a href="login.php">Back to Login</a></p>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
