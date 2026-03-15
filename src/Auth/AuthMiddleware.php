<?php

namespace App\Auth;

class AuthMiddleware
{
    public static function requireJwt(): ?array
    {
        $token = null;

        $authHeader = $_SERVER['HTTP_AUTHORIZATION'] ?? '';
        if ($authHeader && preg_match('/^Bearer\s+(.*)$/i', $authHeader, $matches)) {
            $token = trim($matches[1]);
        }

        if (!$token && !empty($_COOKIE['jwt_token'])) {
            $token = $_COOKIE['jwt_token'];
        }

        if (!$token) {
            return null;
        }

        $auth = new Auth();
        return $auth->getUserFromToken($token);
    }

    public static function requireSession(): ?array
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }

        return $_SESSION['user'] ?? null;
    }

    public static function requireAny(): ?array
    {
        $user = self::requireSession();
        if ($user) {
            return $user;
        }

        return self::requireJwt();
    }
}
