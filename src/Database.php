<?php

require_once __DIR__ . '/Env.php';

/**
 * Koneksi tunggal PDO ke PostgreSQL Fase 3.
 * Konfigurasi dibaca dari environment container atau file .env saat pengembangan lokal.
 */
final class Database
{
    private static ?PDO $pdo = null;

    public static function pdo(): PDO
    {
        if (self::$pdo instanceof PDO) {
            return self::$pdo;
        }
        Env::load(dirname(__DIR__) . '/.env');

        $host = Env::get('DB_HOST', 'localhost');
        $port = Env::get('DB_PORT', '5432');
        $name = Env::get('DB_NAME', 'robotic_club');
        $user = Env::get('DB_USER', 'postgres');
        $pass = Env::get('DB_PASS', 'postgres');

        $dsn = "pgsql:host={$host};port={$port};dbname={$name}";
        self::$pdo = new PDO($dsn, $user, $pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]);
        return self::$pdo;
    }
}
