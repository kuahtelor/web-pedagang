<?php
require_once __DIR__ . '/../model/Lapak.php';
require_once __DIR__ . '/../model/Pedagang.php';

class LapakFactory {
    public static function create() {
        $lapak = new Lapak();

        // Ambil semua ID pedagang
        $pedagangModel = new Pedagang();
        $daftarPedagang = $pedagangModel->semua();
        $id_pedagang = $daftarPedagang[array_rand($daftarPedagang)]['id'] ?? 1;

        // Generate data acak tapi realistis
        $data = [
            'id_pedagang' => $id_pedagang,
            'kode_lapak' => 'LPK-' . strtoupper(substr(md5(uniqid()), 0, 5)),
            'lokasi' => 'Blok ' . chr(rand(65, 90)) . ' No.' . rand(1, 30),
            'biaya_sewa' => rand(100000, 500000),
        ];

        $lapak->tambah($data);
    }

    // ✅ Tambahkan method createMany
    public static function createMany($jumlah = 10) {
        for ($i = 0; $i < $jumlah; $i++) {
            self::create();
        }
    }
}
