<?php
require_once __DIR__ . '/../model/DetailTransaksi.php';
require_once __DIR__ . '/../model/Transaksi.php';
require_once __DIR__ . '/../model/Produk.php';
require_once __DIR__ . '/../helpers/Csrf.php'; // ✅ Tambahkan CSRF
require_once __DIR__ . '/DasarKontrol.php';

class DetailTransaksiKontrol extends DasarKontrol {
    private $model;
    private $transaksiModel;
    private $produkModel;

    public function __construct() {
        $this->model = new DetailTransaksi();
        $this->transaksiModel = new Transaksi();
        $this->produkModel = new Produk();
    }

    public function index() {
        $id_transaksi = $_GET['transaksi_id'] ?? null;
        if (!$id_transaksi) {
            $this->pindah('index.php?page=transaksi');
        }
        
        $data['transaksi'] = $this->transaksiModel->cari($id_transaksi);
        $data['detail'] = $this->model->semuaByTransaksi($id_transaksi);
        // ✅ Hanya tampilkan produk dengan stok > 0
        $data['produk'] = $this->produkModel->semuaAktif();
        $data['transaksi_id'] = $id_transaksi;
        $data['errors'] = []; // ✅ Untuk error message
        $data['old'] = []; // ✅ Untuk old input
        
        $this->tampilan('detail_transaksi/index', $data);
    }

    public function simpan() {
        // ✅ CSRF Protection
        Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
        
        $id_transaksi = $_POST['id_transaksi'];
        $id_produk = $_POST['id_produk'];
        $jumlah = (int)($_POST['jumlah'] ?? 0);
        $harga = (float)($_POST['harga'] ?? 0);
        
        $errors = [];
        
        // ✅ Validasi input
        if ($jumlah <= 0) {
            $errors[] = "Jumlah harus lebih dari 0.";
        }
        
        if ($harga < 0) {
            $errors[] = "Harga tidak boleh negatif.";
        }
        
        // ✅ Validasi stok produk
        $cekStok = $this->produkModel->cekStok($id_produk, $jumlah);
        
        if (!$cekStok['valid']) {
            $produk = $this->produkModel->cari($id_produk);
            $namaProduk = $produk ? $produk['nama'] : "Produk ID: $id_produk";
            $errors[] = "{$namaProduk}: {$cekStok['message']}";
        }
        
        // Jika ada error, kembalikan ke form
        if (!empty($errors)) {
            $data['transaksi'] = $this->transaksiModel->cari($id_transaksi);
            $data['detail'] = $this->model->semuaByTransaksi($id_transaksi);
            $data['produk'] = $this->produkModel->semuaAktif();
            $data['transaksi_id'] = $id_transaksi;
            $data['errors'] = $errors;
            $data['old'] = $_POST;
            
            $this->tampilan('detail_transaksi/index', $data);
            return;
        }
        
        try {
            // Mulai transaction
            $db = $this->produkModel->getConnection();
            $db->beginTransaction();
            
            // 1. Hitung subtotal
            $subtotal = $jumlah * $harga;
            
            // 2. Simpan detail transaksi
            $dataDetail = [
                'id_transaksi' => $id_transaksi,
                'id_produk' => $id_produk,
                'jumlah' => $jumlah,
                'harga' => $harga,
                'subtotal' => $subtotal
            ];
            $this->model->tambah($dataDetail);
            
            // 3. ✅ Kurangi stok produk
            $berhasil = $this->produkModel->kurangiStok($id_produk, $jumlah);
            
            if (!$berhasil) {
                throw new Exception("Gagal mengurangi stok produk.");
            }
            
            // 4. Update total transaksi
            $total = $this->model->totalUntukTransaksi($id_transaksi);
            $this->transaksiModel->perbaruiTotal($id_transaksi, $total);
            
            // Commit transaction
            $db->commit();
            
            // ✅ Regenerate CSRF token
            Csrf::regenerate();
            
            $this->pindah("index.php?page=detail_transaksi&transaksi_id={$id_transaksi}");
            
        } catch (Exception $e) {
            // Rollback jika ada error
            $db->rollBack();
            
            $data['transaksi'] = $this->transaksiModel->cari($id_transaksi);
            $data['detail'] = $this->model->semuaByTransaksi($id_transaksi);
            $data['produk'] = $this->produkModel->semuaAktif();
            $data['transaksi_id'] = $id_transaksi;
            $data['errors'] = ["Gagal menyimpan detail transaksi: " . $e->getMessage()];
            $data['old'] = $_POST;
            
            $this->tampilan('detail_transaksi/index', $data);
        }
    }

    public function hapus() {
        $id = $_GET['id'] ?? null;
        $id_transaksi = $_GET['transaksi_id'] ?? null;
        
        try {
            // ✅ Ambil data detail sebelum dihapus (untuk kembalikan stok)
            $detail = $this->model->cari($id);
            
            if (!$detail) {
                $this->pindah("index.php?page=detail_transaksi&transaksi_id={$id_transaksi}");
                return;
            }
            
            // Mulai transaction
            $db = $this->produkModel->getConnection();
            $db->beginTransaction();
            
            // 1. ✅ Kembalikan stok produk
            $this->produkModel->tambahStok($detail['id_produk'], $detail['jumlah']);
            
            // 2. Hapus detail transaksi
            $this->model->hapus($id);
            
            // 3. Update total transaksi
            $total = $this->model->totalUntukTransaksi($id_transaksi);
            $this->transaksiModel->perbaruiTotal($id_transaksi, $total);
            
            // Commit transaction
            $db->commit();
            
            $this->pindah("index.php?page=detail_transaksi&transaksi_id={$id_transaksi}");
            
        } catch (Exception $e) {
            // Rollback jika ada error
            if (isset($db)) {
                $db->rollBack();
            }
            $this->pindah("index.php?page=detail_transaksi&transaksi_id={$id_transaksi}&error=hapus_gagal");
        }
    }
}