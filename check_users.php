<?php
require 'db_connect.php';
$stmt = $pdo->query('SELECT COUNT(*) as count FROM users');
$row = $stmt->fetch();
echo 'Users: ' . $row['count'] . PHP_EOL;
?>