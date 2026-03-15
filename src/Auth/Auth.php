<?php

namespace App\Auth;

use App\Database;
use PDO;

class Auth
{
    private PDO $db;
    private JWTService $jwt;

    public function __construct()
    {
        $this->db = Database::getConnection();
        $config = require __DIR__ . '/../../config/config.php';
        $this->jwt = new JWTService($config['jwt']);
    }

    public function login(string $email, string $password): ?string
    {
        $stmt = $this->db->prepare('SELECT id, password_hash FROM users WHERE email = :email LIMIT 1');
        $stmt->execute(['email' => $email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$user) {
            return null;
        }

        if (!password_verify($password, $user['password_hash'])) {
            return null;
        }

        return $this->jwt->sign(['user_id' => (int)$user['id']], $this->jwt->getExpiresIn());
    }

    public function getUserFromToken(string $token): ?array
    {
        $payload = $this->jwt->verify($token);
        if (!$payload || !isset($payload['user_id'])) {
            return null;
        }

        $stmt = $this->db->prepare('SELECT id, email, created_at FROM users WHERE id = :id');
        $stmt->execute(['id' => $payload['user_id']]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public function getJwtService(): JWTService
    {
        return $this->jwt;
    }
}
