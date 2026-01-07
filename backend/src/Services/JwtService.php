<?php

namespace App\Services;

use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Exception;

class JwtService
{
    private string $secret;
    private int $expiry;

    public function __construct(string $secret, int $expiry = 3600)
    {
        $this->secret = $secret;
        $this->expiry = $expiry;
    }

    public function generate(array $payload): string
    {
        $issuedAt = time();
        $expire = $issuedAt + $this->expiry;

        $tokenPayload = array_merge($payload, [
            'iat' => $issuedAt,
            'exp' => $expire,
        ]);

        return JWT::encode($tokenPayload, $this->secret, 'HS256');
    }

    public function verify(string $token): ?object
    {
        try {
            return JWT::decode($token, new Key($this->secret, 'HS256'));
        } catch (Exception $e) {
            return null;
        }
    }

    public function decode(string $token): ?array
    {
        $decoded = $this->verify($token);
        return $decoded ? (array)$decoded : null;
    }
}
