<?php
$pageTitle = 'Reset Password';
require_once 'header.php';

$token  = $_GET['token'] ?? '';
$errors = [];
$done   = false;

if ($token === '') {
    $errors[] = 'Invalid or missing reset token.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $token !== '') {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (strlen($password) < 6) $errors[] = 'Password must be at least 6 characters.';
    if ($password !== $confirm) $errors[] = 'Passwords do not match.';

    if (empty($errors)) {
        $ok = resetPassword($token, $password);
        if ($ok) {
            $done = true;
        } else {
            $errors[] = 'Token is invalid or has expired. Please request a new reset link.';
        }
    }
}
?>

<div class="auth-card">
    <div class="card shadow">
        <div class="card-body p-4">
            <h3 class="card-title text-center mb-4"><i class="bi bi-shield-lock"></i> Reset Password</h3>

            <?php if ($done): ?>
                <div class="alert alert-success">
                    Your password has been reset. <a href="login.php">Login now</a>.
                </div>
            <?php else: ?>

                <?php if ($errors): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
                    </div>
                <?php endif; ?>

                <?php if ($token): ?>
                    <form method="post" novalidate>
                        <div class="mb-3">
                            <label class="form-label">New Password</label>
                            <input type="password" name="password" class="form-control" required minlength="6">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Confirm Password</label>
                            <input type="password" name="confirm" class="form-control" required>
                        </div>
                        <button type="submit" class="btn btn-primary w-100"><i class="bi bi-check-lg"></i> Reset Password</button>
                    </form>
                <?php else: ?>
                    <a href="forgot_password.php" class="btn btn-outline-primary w-100">Request a new reset link</a>
                <?php endif; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
