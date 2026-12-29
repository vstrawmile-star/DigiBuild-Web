<?php
require 'db_connect.php';

try {
    // Simple query to verify connection
    $stmt = $pdo->query('SELECT VERSION() as version');
    $result = $stmt->fetch();
    echo "Connected to MySQL version: " . $result['version'] . PHP_EOL;

    // Check if database exists
    $stmt = $pdo->query('SELECT DATABASE() as db');
    $result = $stmt->fetch();
    echo "Current database: " . $result['db'] . PHP_EOL;

    // Check users table
    $stmt = $pdo->query('SELECT COUNT(*) as count FROM users');
    $result = $stmt->fetch();
    echo "Users in database: " . $result['count'] . PHP_EOL;

    echo "__DIR__: " . __DIR__ . PHP_EOL;

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
?>