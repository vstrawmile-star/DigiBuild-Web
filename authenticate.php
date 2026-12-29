<?php
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Show any uncaught exception as the response body so we see the real error
set_exception_handler(function (Throwable $e) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo "Error: " . $e->getMessage() . "\n\nFile: " . $e->getFile() . " (" . $e->getLine() . ")\n\n" . $e->getTraceAsString();
    exit;
});

// Ensure consistent session configuration
$sessionPath = __DIR__ . '/sessions';
if (is_dir($sessionPath) && is_writable($sessionPath)) {
    session_save_path($sessionPath);
}
// Configure session for better persistence
ini_set('session.cookie_lifetime', 86400); // 24 hours
ini_set('session.gc_maxlifetime', 86400); // 24 hours
session_start();

require_once __DIR__ . '/db.php';

if (!isset($pdo)) {
    http_response_code(500);
    header('Content-Type: text/plain; charset=utf-8');
    echo 'Error: Database connection failed (no $pdo). Check db_connect.php and that MySQL is running.';
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: login.php');
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = $_POST['role'] ?? 'user';
$redirectForm = $role === 'admin' ? 'admin_login.php' : 'login.php';

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $_SESSION['error'] = 'Invalid email.';
    header("Location: $redirectForm");
    exit;
}

try {
    $stmt = $pdo->prepare('SELECT id, name, email, password_hash, role FROM users WHERE email = ? AND role = ? LIMIT 1');
    $stmt->execute([$email, $role]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        // session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['name'] = $user['name'];
        $_SESSION['role'] = $user['role'];
        if ($user['role'] === 'admin') {
            header('Location: dashboard_admin.php');
        } else {
            header('Location: dashboard_user.php');
        }
        exit;
    }
} catch (Exception $e) {
    error_log('Authentication error: ' . $e->getMessage());
    $_SESSION['error'] = 'Server error.';
    header("Location: $redirectForm");
    exit;
}

$_SESSION['error'] = 'Invalid credentials.';
header("Location: $redirectForm");
exit;
