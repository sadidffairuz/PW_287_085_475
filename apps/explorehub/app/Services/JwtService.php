<?php

namespace App\Services;

use InvalidArgumentException;
use RuntimeException;

/**
 * ExploreHub — RFC 7519 JWT Service (HS256)
 *
 * Membuat dan memverifikasi JSON Web Token (header.payload.signature)
 * tanpa bergantung pada paket pihak ketiga.
 */
class JwtService
{
    private string $secret;
    private int $ttl;

    public function __construct(?string $secret = null, ?int $ttl = null)
    {
        $configuredSecret = $secret ?? (string) config('jwt.secret', config('app.key'));

        if (str_starts_with($configuredSecret, 'base64:')) {
            $decoded = base64_decode(substr($configuredSecret, 7), true);
            $configuredSecret = $decoded !== false ? $decoded : $configuredSecret;
        }

        if ($configuredSecret === '') {
            throw new RuntimeException('JWT secret key belum dikonfigurasi.');
        }

        $this->secret = $configuredSecret;
        $this->ttl = $ttl ?? (int) config('jwt.ttl', 3600);
    }

    /**
     * Membuat JWT token HS256 dari payload klaim.
     */
    public function encode(array $claims, ?int $ttl = null): string
    {
        $now = time();
        $lifetime = $ttl ?? $this->ttl;

        $header = [
            'alg' => 'HS256',
            'typ' => 'JWT',
        ];

        $payload = array_merge([
            'iss' => config('app.url', 'http://localhost'),
            'iat' => $now,
            'exp' => $now + $lifetime,
        ], $claims);

        $encodedHeader = $this->base64UrlEncode(json_encode($header, JSON_THROW_ON_ERROR));
        $encodedPayload = $this->base64UrlEncode(json_encode($payload, JSON_THROW_ON_ERROR));

        $signingInput = $encodedHeader . '.' . $encodedPayload;
        $signature = hash_hmac('sha256', $signingInput, $this->secret, true);
        $encodedSignature = $this->base64UrlEncode($signature);

        return $signingInput . '.' . $encodedSignature;
    }

    /**
     * Memverifikasi tanda tangan dan masa berlaku JWT token.
     *
     * @throws InvalidArgumentException Jika format/tanda tangan token tidak valid.
     * @throws RuntimeException Jika token sudah kedaluwarsa.
     */
    public function decode(string $token): array
    {
        $parts = explode('.', $token);
        if (count($parts) !== 3) {
            throw new InvalidArgumentException('Token is invalid.');
        }

        [$encodedHeader, $encodedPayload, $encodedSignature] = $parts;

        $headerJson = $this->base64UrlDecode($encodedHeader);
        $payloadJson = $this->base64UrlDecode($encodedPayload);
        $signature = $this->base64UrlDecode($encodedSignature);

        if ($headerJson === false || $payloadJson === false || $signature === false) {
            throw new InvalidArgumentException('Token is invalid.');
        }

        $header = json_decode($headerJson, true);
        $payload = json_decode($payloadJson, true);

        if (!is_array($header) || !is_array($payload) || ($header['alg'] ?? '') !== 'HS256') {
            throw new InvalidArgumentException('Token is invalid.');
        }

        $expectedSignature = hash_hmac('sha256', $encodedHeader . '.' . $encodedPayload, $this->secret, true);
        if (!hash_equals($expectedSignature, $signature)) {
            throw new InvalidArgumentException('Token is invalid.');
        }

        if (isset($payload['exp']) && time() >= (int) $payload['exp']) {
            throw new RuntimeException('Token has expired.');
        }

        return $payload;
    }

    public function getTtl(): int
    {
        return $this->ttl;
    }

    private function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    private function base64UrlDecode(string $data): string|false
    {
        $remainder = strlen($data) % 4;
        if ($remainder !== 0) {
            $data .= str_repeat('=', 4 - $remainder);
        }

        return base64_decode(strtr($data, '-_', '+/'), true);
    }
}
