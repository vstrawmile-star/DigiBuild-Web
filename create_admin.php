<?php
// Run this once to create an initial admin account.
// After creating the admin, delete or restrict access to this file.
require_once __DIR__ . '/db.php';

$email = 'admin@digibuild.local';
$password = 'Admin@123';
$name = 'Administrator';

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = ? AND role = ? LIMIT 1');
$stmt->execute([$email, 'admin']);
if ($stmt->fetch()) {
    echo "Admin account already exists for $email";
    exit;
}

$hash = password_hash($password, PASSWORD_DEFAULT);
$insert = $pdo->prepare('INSERT INTO users (name, email, password_hash, role) VALUES (?, ?, ?, ?)');
$insert->execute([$name, $email, $hash, 'admin']);

echo "Created admin user: $email with password: $password\n";
echo "Please delete or secure create_admin.php after use.";
