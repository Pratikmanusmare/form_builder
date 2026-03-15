<?php

namespace App\Auth;

class JWTService
{
    private string $secret;
    private string $algo;
    private int $expiresIn;

    public function __construct(array $config)
    {
        $this->secret = $config['secret'];
        $this->algo = $config['algo'] ?? 'HS256';
        $this->expiresIn = (int)($config['expires_in'] ?? 3600);
    }

    public function getExpiresIn(): int
    {
        return $this->expiresIn;
    }

    public function sign(array $payload, int $expiresIn = 3600): string
    {
        $header = $this->base64UrlEncode(json_encode(['typ' => 'JWT', 'alg' => $this->algo]));
        $payload['iat'] = time();
        $payload['exp'] = time() + $expiresIn;
        $payload = $this->base64UrlEncode(json_encode($payload));

        $signature = $this->signHash("{$header}.{$payload}");

        return "{$header}.{$payload}.{$signature}";
    }

    public function verify(string $token): ?array
    {
        [$header, $payload, $signature] = explode('.', $token) + [null, null, null];
        if (!$header || !$payload || !$signature) {
            return null;
        }

        $expected = $this->signHash("{$header}.{$payload}");
        if (!hash_equals($expected, $signature)) {
            return null;
        }

        $data = json_decode($this->base64UrlDecode($payload), true);
        if (!is_array($data)) {
            return null;
        }

        if (isset($data['exp']) && time() > $data['exp']) {
            return null;
        }

        return $data;
    }

    private function signHash(string $data): string
    {
        return $this->base64UrlEncode(hash_hmac('sha256', $data, $this->secret, true));
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }
}
