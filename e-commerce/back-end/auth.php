<?php
require_once __DIR__ . '/db.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function registerUser($name, $email, $password)
{
    $pdo = getPDO();

    // Check duplicate
    $stmt = $pdo->prepare('SELECT id FROM users WHERE email = ?');
    $stmt->execute([$email]);
    if ($stmt->fetch()) {
        return ['ok' => false, 'msg' => 'Email already registered.'];
    }

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $stmt = $pdo->prepare('INSERT INTO users (name, email, password) VALUES (?, ?, ?)');
    $stmt->execute([$name, $email, $hash]);

    // Automation 4 – Welcome email on registration
    require_once __DIR__ . '/functions.php';
    $html  = "<h3>Welcome to our store, " . htmlspecialchars($name) . "!</h3>";
    $html .= "<p>Your account has been created. Start shopping now!</p>";
    $html .= "<p><a href='" . BASE_URL . "/front-end/index.php'>Browse products</a></p>";
    send_email($email, 'Welcome to E-Commerce Demo!', $html);

    return ['ok' => true, 'msg' => 'Registration successful.'];
}

function loginUser($email, $password)
{
    $pdo = getPDO();
    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if (!$user || !password_verify($password, $user['password'])) {
        return ['ok' => false, 'msg' => 'Invalid email or password.'];
    }

    $_SESSION['user_id']    = $user['id'];
    $_SESSION['user_name']  = $user['name'];
    $_SESSION['user_email'] = $user['email'];
    return ['ok' => true, 'msg' => 'Login successful.'];
}

function isLoggedIn()
{
    return isset($_SESSION['user_id']);
}

function requireLogin()
{
    if (!isLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}

function logoutUser()
{
    session_destroy();
    header('Location: login.php');
    exit;
}
