<?php
class Koneksi {
    private static $instansi = null;
    private $pdo;

    private function __construct() {
        $host = '127.0.0.1';
        $db   = 'manajemen_pisang';
        $user = 'root';
        $pass = '';
        $charset = 'utf8mb4';

        $dsn = "mysql:host=$host;dbname=$db;charset=$charset";
        $opsi = [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ];
        $this->pdo = new PDO($dsn, $user, $pass, $opsi);
    }

    public static function ambilInstansi() {
        if (self::$instansi === null) {
            self::$instansi = new Koneksi();
        }
        return self::$instansi;
    }

    public function ambilKoneksi() {
        return $this->pdo;
    }
}
