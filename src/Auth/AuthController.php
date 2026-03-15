<?php

namespace App\Auth;

use App\Helpers;

class AuthController
{
    public function showLogin(): void
    {
        session_start();
        Helpers::render('login.php', [
            'error' => '',
        ]);
    }

    public function login(): void
    {
        session_start();

        $token = $_POST['csrf_token'] ?? '';
        if (!Helpers::validateCsrfToken($token)) {
            Helpers::render('login.php', [
                'error' => 'Invalid CSRF token.',
            ]);
            return;
        }

        $email = trim($_POST['email'] ?? '');
        $password = trim($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            Helpers::render('login.php', [
                'error' => 'Email and password are required.',
            ]);
            return;
        }

        $auth = new Auth();
        $token = $auth->login($email, $password);

        if (!$token) {
            Helpers::render('login.php', [
                'error' => 'Invalid email or password.',
            ]);
            return;
        }

        $user = $auth->getUserFromToken($token);
        $_SESSION['user'] = $user;

        // Set token cookie for API
        setcookie('jwt_token', $token, [
            'httponly' => true,
            'samesite' => 'Lax',
            'path' => '/',
        ]);

        Helpers::redirect('/admin/forms');
    }

    public function logout(): void
    {
        session_start();
        $_SESSION = [];
        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(session_name(), '', time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );
        }
        session_destroy();

        setcookie('jwt_token', '', time() - 3600, '/', '', false, true);

        Helpers::redirect('/admin/login');
    }

    public function apiLogin(): void
    {
        $data = json_decode(file_get_contents('php://input'), true);
        $email = trim($data['email'] ?? '');
        $password = trim($data['password'] ?? '');

        if ($email === '' || $password === '') {
            Helpers::jsonResponse(['error' => 'email and password are required'], 400);
        }

        $auth = new Auth();
        $token = $auth->login($email, $password);

        if (!$token) {
            Helpers::jsonResponse(['error' => 'Invalid credentials'], 401);
        }

        Helpers::jsonResponse(['token' => $token]);
    }
}
