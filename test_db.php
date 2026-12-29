<?php
/**
 * Open in browser: http://localhost:8000/test_db.php
 * Shows the exact error if DB or session fails.
 */
ini_set('display_errors', 1);
error_reporting(E_ALL);
header('Content-Type: text/plain; charset=utf-8');

$sessionPath = 'C:\xampp\tmp';
if (is_dir($sessionPath) && is_writable($sessionPath)) {
    session_save_path($sessionPath);
}
if (!session_start()) {
    echo "FAILED: session_start() failed.\n";
    exit;
}

echo "1. Testing session...\n";
echo "   SUCCESS: session started.\n";
echo "   OK\n\n";

echo "2. Loading DB connection...\n";
try {
    require_once __DIR__ . '/db_connect.php';
} catch (Throwable $e) {
    echo "   FAILED: " . $e->getMessage() . "\n";
    exit;
}
if (!isset($pdo)) {
    echo "   FAILED: \$pdo not set (db_connect.php may have exited).\n";
    exit;
}
echo "   OK\n\n";

echo "3. Querying users table...\n";
try {
    $stmt = $pdo->query('SELECT COUNT(*) FROM users');
    $n = $stmt->fetchColumn();
    echo "   OK (users count: $n)\n\n";
} catch (Throwable $e) {
    echo "   FAILED: " . $e->getMessage() . "\n";
    exit;
}

echo "All checks passed. Login should work.\n";
