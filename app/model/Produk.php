<?php
require_once __DIR__ . '/../../config/Koneksi.php';

class Produk {
    private $db;
    
    public function __construct() {
        $this->db = Koneksi::ambilInstansi()->ambilKoneksi();
    }

    public function semua() {
        $stmt = $this->db->query("SELECT * FROM produk ORDER BY id DESC");
        return $stmt->fetchAll();
    }

    // ✅ Method baru: Ambil produk dengan stok > 0 (untuk form transaksi)
    public function semuaAktif() {
        $stmt = $this->db->query("SELECT * FROM produk WHERE stok > 0 ORDER BY nama");
        return $stmt->fetchAll();
    }

    public function cari($id) {
        $stmt = $this->db->prepare("SELECT * FROM produk WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function tambah($data) {
        // ✅ Hapus created_at jika kolom tidak ada
        $stmt = $this->db->prepare("INSERT INTO produk (nama,jenis,harga,stok) VALUES (?,?,?,?)");
        return $stmt->execute([$data['nama'],$data['jenis'],$data['harga'],$data['stok']]);
    }

    public function perbarui($id,$data) {
        // ✅ Hapus updated_at dari query
        $stmt = $this->db->prepare("UPDATE produk SET nama=?, jenis=?, harga=?, stok=? WHERE id=?");
        return $stmt->execute([$data['nama'],$data['jenis'],$data['harga'],$data['stok'],$id]);
    }

    // ✅ Soft delete (tanpa deleted_at jika kolom tidak ada)
    public function hapus($id) {
        // Jika tidak ada kolom deleted_at, gunakan hard delete
        $stmt = $this->db->prepare("DELETE FROM produk WHERE id=?");
        return $stmt->execute([$id]);
    }

    // ✅ Method baru: Cek ketersediaan stok
    public function cekStok($id, $jumlah) {
        $produk = $this->cari($id);
        
        if (!$produk) {
            return ['valid' => false, 'message' => 'Produk tidak ditemukan'];
        }
        
        if ($produk['stok'] <= 0) {
            return ['valid' => false, 'message' => 'Produk habis (stok 0)'];
        }
        
        if ($produk['stok'] < $jumlah) {
            return [
                'valid' => false, 
                'message' => "Stok tidak cukup. Tersedia: {$produk['stok']}, diminta: {$jumlah}"
            ];
        }
        
        return ['valid' => true, 'message' => 'Stok tersedia', 'produk' => $produk];
    }

    // ✅ Method baru: Kurangi stok (dengan validasi)
    public function kurangiStok($id, $jumlah) {
        // Cek stok dulu
        $cek = $this->cekStok($id, $jumlah);
        if (!$cek['valid']) {
            return false;
        }

        // Kurangi stok dengan WHERE condition untuk atomic operation
        $stmt = $this->db->prepare("
            UPDATE produk 
            SET stok = stok - ? 
            WHERE id = ? AND stok >= ?
        ");
        $result = $stmt->execute([$jumlah, $id, $jumlah]);
        
        // Return true jika ada row yang ter-update
        return $result && $stmt->rowCount() > 0;
    }

    // ✅ Method baru: Tambah stok (untuk retur/pembatalan transaksi)
    public function tambahStok($id, $jumlah) {
        $stmt = $this->db->prepare("
            UPDATE produk 
            SET stok = stok + ? 
            WHERE id = ?
        ");
        return $stmt->execute([$jumlah, $id]);
    }

    // ✅ Method baru: Get connection untuk transaction
    public function getConnection() {
        return $this->db;
    }
}