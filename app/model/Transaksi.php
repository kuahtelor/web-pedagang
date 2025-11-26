<?php
require_once __DIR__ . '/../../config/Koneksi.php';

class Transaksi {
    private $db;
    public function __construct() {
        $this->db = Koneksi::ambilInstansi()->ambilKoneksi();
    }

    public function semua() {
        $stmt = $this->db->query("SELECT t.*, p.nama AS nama_pedagang, l.kode_lapak FROM transaksi t LEFT JOIN pedagang p ON t.id_pedagang=p.id LEFT JOIN lapak l ON t.id_lapak=l.id ORDER BY t.id DESC");
        return $stmt->fetchAll();
    }

    public function cari($id) {
        $stmt = $this->db->prepare("SELECT * FROM transaksi WHERE id=?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function tambah($data) {
        $stmt = $this->db->prepare("INSERT INTO transaksi (id_pedagang,id_lapak,total,keterangan) VALUES (?,?,?,?)");
        $stmt->execute([$data['id_pedagang'],$data['id_lapak'],$data['total'],$data['keterangan']]);
        return $this->db->lastInsertId();
    }

    public function perbaruiTotal($id,$total) {
        $stmt = $this->db->prepare("UPDATE transaksi SET total=? WHERE id=?");
        return $stmt->execute([$total,$id]);
    }

    public function hapus($id) {
        $stmt = $this->db->prepare("DELETE FROM transaksi WHERE id=?");
        return $stmt->execute([$id]);
    }
}
