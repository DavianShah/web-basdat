<?php

require_once __DIR__ . '/Database.php';

/**
 * Autentikasi dan otorisasi berbasis sesi.
 * Role: ADMIN (akses penuh) dan PEMIMPIN (dibatasi pada proyek miliknya).
 */
final class Auth
{
    public static function start(): void
    {
        if (session_status() === PHP_SESSION_NONE) {
            $https = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off')
                || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
            session_set_cookie_params([
                'lifetime' => 0,
                'path' => '/',
                'httponly' => true,
                'samesite' => 'Lax',
                'secure' => $https,
            ]);
            session_start();
        }
    }

    /** Proyek yang membatasi data untuk pemimpin; null = tanpa batasan (admin). */
    public static function scopeProjectId(): ?string
    {
        if (self::isAdmin()) {
            return null;
        }
        $user = self::user();
        $pid = $user['proyek_id'] ?? null;
        return is_string($pid) && $pid !== '' ? $pid : '';
    }

    /** NIM yang boleh dilihat pemimpin: member dengan penugasan pada proyek miliknya.
     *  Null = tanpa batasan (admin); array kosong = pemimpin tanpa proyek. */
    public static function scopedNims(): ?array
    {
        if (self::isAdmin()) {
            return null;
        }
        $user = self::user();
        $pid = $user['proyek_id'] ?? null;
        if ($pid === null) {
            return [];
        }
        $stmt = Database::pdo()->prepare('SELECT nim FROM penugasan WHERE proyek_id = :pid');
        $stmt->execute([':pid' => $pid]);
        return array_column($stmt->fetchAll(), 'nim');
    }

    /** Saring baris yang punya kolom 'nim' agar hanya memuat NIM dalam cakupan. */
    public static function filterByNim(array $rows): array
    {
        $nims = self::scopedNims();
        if ($nims === null) {
            return $rows;
        }
        return array_values(array_filter($rows, fn ($r) => in_array($r['nim'] ?? null, $nims, true)));
    }

    /** @return array<string, mixed>|null */
    public static function user(): ?array
    {
        return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
    }

    public static function login(string $email, string $password): bool
    {
        $stmt = Database::pdo()->prepare(
            'SELECT id, email, password_hash, role, proyek_id FROM app_user WHERE email = :email AND is_active = TRUE'
        );
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();
        if (!$user || !password_verify($password, $user['password_hash'])) {
            return false;
        }
        session_regenerate_id(true);
        unset($user['password_hash']);
        $_SESSION['user'] = $user;
        return true;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
    }

    public static function check(): bool
    {
        return self::user() !== null;
    }

    public static function isAdmin(): bool
    {
        $user = self::user();
        return $user !== null && $user['role'] === 'ADMIN';
    }

    public static function isPemimpin(): bool
    {
        $user = self::user();
        return $user !== null && $user['role'] === 'PEMIMPIN';
    }

    /** Pemimpin hanya boleh mengakses proyek miliknya. */
    public static function canAccessProject(?string $proyekId): bool
    {
        if (self::isAdmin()) {
            return true;
        }
        $user = self::user();
        return $user !== null && isset($user['proyek_id']) && $user['proyek_id'] !== null
            && $user['proyek_id'] === $proyekId;
    }

    public static function requireLogin(): void
    {
        if (!self::check()) {
            header('Location: /login');
            exit;
        }
    }

    public static function requireAdmin(): void
    {
        self::requireLogin();
        if (!self::isAdmin()) {
            http_response_code(403);
            echo 'Akses ditolak.';
            exit;
        }
    }
}
