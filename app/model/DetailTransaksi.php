<?php
require_once __DIR__ . '/../../config/Koneksi.php';

class DetailTransaksi {
    private $db;
    
    public function __construct() {
        $this->db = Koneksi::ambilInstansi()->ambilKoneksi();
    }

    public function semuaByTransaksi($id_transaksi) {
        $stmt = $this->db->prepare("
            SELECT dt.*, pr.nama AS nama_produk, pr.stok AS stok_tersedia 
            FROM detail_transaksi dt 
            LEFT JOIN produk pr ON dt.id_produk = pr.id 
            WHERE dt.id_transaksi = ?
        ");
        $stmt->execute([$id_transaksi]);
        return $stmt->fetchAll();
    }

    // ✅ Method baru: Cari detail by ID (untuk kembalikan stok saat hapus)
    public function cari($id) {
        $stmt = $this->db->prepare("SELECT * FROM detail_transaksi WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function tambah($data) {
        // ⚠️ JANGAN kurangi stok di sini!
        // Biarkan controller yang handle dengan validasi lengkap
        
        // Hitung subtotal
        $subtotal = $data['jumlah'] * $data['harga'];
        
        // Simpan detail transaksi
        $stmt = $this->db->prepare("
            INSERT INTO detail_transaksi (id_transaksi, id_produk, jumlah, harga, subtotal) 
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([
            $data['id_transaksi'],
            $data['id_produk'],
            $data['jumlah'],
            $data['harga'],
            $subtotal
        ]);

        return $this->db->lastInsertId();
    }

    public function totalUntukTransaksi($id_transaksi) {
        $stmt = $this->db->prepare("
            SELECT COALESCE(SUM(subtotal), 0) AS total 
            FROM detail_transaksi 
            WHERE id_transaksi = ?
        ");
        $stmt->execute([$id_transaksi]);
        $row = $stmt->fetch();
        return $row ? (float)$row['total'] : 0;
    }

    public function hapus($id) {
        // ⚠️ JANGAN kembalikan stok di sini!
        // Biarkan controller yang handle
        
        $stmt = $this->db->prepare("DELETE FROM detail_transaksi WHERE id = ?");
        return $stmt->execute([$id]);
    }

    // ✅ Method baru: Hitung total item dalam transaksi
    public function totalItemTransaksi($id_transaksi) {
        $stmt = $this->db->prepare("
            SELECT COUNT(*) AS total_item 
            FROM detail_transaksi 
            WHERE id_transaksi = ?
        ");
        $stmt->execute([$id_transaksi]);
        $row = $stmt->fetch();
        return $row ? (int)$row['total_item'] : 0;
    }

    // ✅ Method baru: Cek apakah produk sudah ada di transaksi
    public function cekProdukSudahAda($id_transaksi, $id_produk) {
        $stmt = $this->db->prepare("
            SELECT * FROM detail_transaksi 
            WHERE id_transaksi = ? AND id_produk = ?
        ");
        $stmt->execute([$id_transaksi, $id_produk]);
        return $stmt->fetch();
    }

    // ✅ Method baru: Update jumlah jika produk sudah ada (opsional)
    public function tambahJumlah($id, $jumlahTambahan) {
        $stmt = $this->db->prepare("
            UPDATE detail_transaksi 
            SET jumlah = jumlah + ?, 
                subtotal = (jumlah + ?) * harga 
            WHERE id = ?
        ");
        return $stmt->execute([$jumlahTambahan, $jumlahTambahan, $id]);
    }
}