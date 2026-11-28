<?php

declare(strict_types=1);

namespace App\Http;

final class CookieAuth
{
    public const NAME = 'omni_access_token';

    public static function isHttps(): bool
    {
        $https = $_SERVER['HTTPS'] ?? '';
        if ($https !== '' && strtolower((string) $https) !== 'off') {
            return true;
        }
        $forwarded = strtolower((string) ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? ''));
        return $forwarded === 'https';
    }

    public static function set(string $token, int $ttlSeconds): void
    {
        $expires = time() + max(60, $ttlSeconds);
        setcookie(self::NAME, $token, [
            'expires' => $expires,
            'path' => '/',
            'secure' => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
    }

    public static function clear(): void
    {
        setcookie(self::NAME, '', [
            'expires' => time() - 3600,
            'path' => '/',
            'secure' => self::isHttps(),
            'httponly' => true,
            'samesite' => 'Strict',
        ]);
    }

    public static function getFromRequest(Request $request): ?string
    {
        $value = $request->cookies[self::NAME] ?? null;
        return is_string($value) && $value !== '' ? $value : null;
    }
}
