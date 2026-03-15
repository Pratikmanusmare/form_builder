<?php

require_once __DIR__ . '/src/Database.php';

use App\Database;

$pdo = Database::getConnection();

$email = $argv[1] ?? 'admin@gmail.com';
$password = $argv[2] ?? 'admin123';

$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email');
$stmt->execute(['email' => $email]);
$user = $stmt->fetch();

if ($user) {
    echo "User already exists: {$email}\n";
    exit(0);
}

$stmt = $pdo->prepare('INSERT INTO users (email, password_hash) VALUES (:email, :hash)');
$stmt->execute(['email' => $email, 'hash' => $hash]);

echo "Created admin user: {$email}\n";
