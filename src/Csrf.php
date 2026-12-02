<?php

require_once __DIR__ . '/Auth.php';

/**
 * Perlindungan CSRF: satu token per sesi, divalidasi pada setiap POST.
 */
final class Csrf
{
    public static function token(): string
    {
        Auth::start();
        if (empty($_SESSION['csrf'])) {
            $_SESSION['csrf'] = bin2hex(random_bytes(32));
        }
        return $_SESSION['csrf'];
    }

    public static function field(): string
    {
        return '<input type="hidden" name="csrf" value="' . htmlspecialchars(self::token(), ENT_QUOTES) . '">';
    }

    public static function verify(?string $token): bool
    {
        Auth::start();
        $session = $_SESSION['csrf'] ?? '';
        return is_string($token) && $token !== '' && $session !== '' && hash_equals($session, $token);
    }

    public static function guard(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && !self::verify($_POST['csrf'] ?? null)) {
            http_response_code(403);
            echo 'Sesi tidak valid, silakan muat ulang halaman.';
            exit;
        }
    }
}
