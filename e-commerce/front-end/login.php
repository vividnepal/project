<?php
$pageTitle = 'Login';
require_once 'header.php';

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = 'Email and password are required.';
    } else {
        $result = loginUser($email, $password);
        if ($result['ok']) {
            header('Location: index.php');
            exit;
        } else {
            $errors[] = $result['msg'];
        }
    }
}
?>

<div class="auth-card">
    <div class="card shadow">
        <div class="card-body p-4">
            <h3 class="card-title text-center mb-4"><i class="bi bi-box-arrow-in-right"></i> Login</h3>

            <?php if ($errors): ?>
                <div class="alert alert-danger">
                    <ul class="mb-0"><?php foreach ($errors as $e) echo "<li>$e</li>"; ?></ul>
                </div>
            <?php endif; ?>

            <form method="post" novalidate>
                <div class="mb-3">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>">
                </div>
                <div class="mb-3">
                    <label class="form-label">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-primary w-100"><i class="bi bi-box-arrow-in-right"></i> Login</button>
            </form>

            <div class="text-center mt-3">
                <a href="forgot_password.php">Forgot password?</a>
            </div>
            <p class="text-center mt-2 mb-0">Don't have an account? <a href="register.php">Register</a></p>
        </div>
    </div>
</div>

<?php require_once 'footer.php'; ?>
