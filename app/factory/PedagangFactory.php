<?php
require_once __DIR__ . '/../model/Pedagang.php';

class PedagangFactory {
    public static function create($jumlah = 10) {
        $pedagang = new Pedagang();
        $list = [];

        for ($i = 1; $i <= $jumlah; $i++) {
            $data = [
                ':nama' => "Pedagang " . $i,
                ':no_hp' => "08" . rand(1000000000, 9999999999),
                ':email' => "pedagang{$i}_" . rand(100, 999) . "@example.com",
                ':alamat' => "Jl. Pisang No. " . rand(1, 100)
            ];

            // Simpan ke database menggunakan method tambah()
            if ($pedagang->tambah($data)) {
                $list[] = $data;
            }
        }

        return $list;
    }
}