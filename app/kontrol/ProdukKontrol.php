<?php
require_once __DIR__ . '/../model/Produk.php';
require_once __DIR__ . '/../helpers/Csrf.php';
require_once __DIR__ . '/DasarKontrol.php';

class ProdukKontrol extends DasarKontrol {
    private $model;
    public function __construct() {
        $this->model = new Produk();
    }

    public function index() {
        $data['produk'] = $this->model->semua();
        $this->tampilan('produk/index', $data);
    }

    public function tambah() {
        // ✅ Kirim data errors dan old untuk form
        $this->tampilan('produk/tambah', ['errors' => [], 'old' => []]);
    }

    public function simpan() {
        // CSRF Protection
        Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
        
        // ✅ Ambil dan sanitasi data
        $nama = trim($_POST['nama'] ?? '');
        $jenis = trim($_POST['jenis'] ?? '');
        $harga = $_POST['harga'] ?? 0;
        $stok = $_POST['stok'] ?? 0;
        
        // ✅ Array untuk menyimpan error
        $errors = [];
        
        // Validasi nama
        if ($nama === '') {
            $errors[] = "Nama produk wajib diisi.";
        }
        
        // Validasi jenis
        $jenisValid = ['Buah Segar', 'Olahan', 'Frozen'];
        if (!in_array($jenis, $jenisValid)) {
            $errors[] = "Jenis produk harus dipilih dari: Buah Segar, Olahan, atau Frozen.";
        }
        
        // ✅ Validasi harga tidak boleh negatif
        if ($harga < 0) {
            $errors[] = "Harga tidak boleh negatif.";
        }
        
        // ✅ Validasi stok tidak boleh negatif (PENTING!)
        if ($stok < 0) {
            $errors[] = "Stok tidak boleh negatif (minus).";
        }
        
        // Jika ada error, kembalikan ke form
        if (!empty($errors)) {
            $this->tampilan('produk/tambah', [
                'errors' => $errors,
                'old' => $_POST
            ]);
            return;
        }
        
        // Simpan data jika validasi lolos
        $data = [
            'nama' => $nama,
            'jenis' => $jenis,
            'harga' => $harga,
            'stok' => $stok
        ];
        $this->model->tambah($data);
        
        // Regenerate token
        Csrf::regenerate();
        
        $this->pindah('index.php?page=produk');
    }

    public function ubah() {
        $id = $_GET['id'] ?? null;
        $data['produk'] = $this->model->cari($id);
        
        // ✅ Tambahkan errors untuk handling error
        $data['errors'] = [];
        
        $this->tampilan('produk/ubah', $data);
    }

    public function perbarui() {
        // CSRF Protection
        Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
        
        $id = $_POST['id'] ?? null;
        $nama = trim($_POST['nama'] ?? '');
        $jenis = trim($_POST['jenis'] ?? '');
        $harga = $_POST['harga'] ?? 0;
        $stok = $_POST['stok'] ?? 0;
        
        // ✅ Array untuk menyimpan error
        $errors = [];
        
        // Validasi nama
        if ($nama === '') {
            $errors[] = "Nama produk wajib diisi.";
        }
        
        // Validasi jenis
        $jenisValid = ['Buah Segar', 'Olahan', 'Frozen'];
        if (!in_array($jenis, $jenisValid)) {
            $errors[] = "Jenis produk harus dipilih dari: Buah Segar, Olahan, atau Frozen.";
        }
        
        // ✅ Validasi harga tidak boleh negatif
        if ($harga < 0) {
            $errors[] = "Harga tidak boleh negatif.";
        }
        
        // ✅ Validasi stok tidak boleh negatif (PENTING!)
        if ($stok < 0) {
            $errors[] = "Stok tidak boleh negatif (minus).";
        }
        
        // Jika ada error, kembalikan ke form dengan data lama
        if (!empty($errors)) {
            $produk = $this->model->cari($id);
            $produk['nama'] = $nama;
            $produk['jenis'] = $jenis;
            $produk['harga'] = $harga;
            $produk['stok'] = $stok;
            
            $this->tampilan('produk/ubah', [
                'produk' => $produk,
                'errors' => $errors
            ]);
            return;
        }
        
        // Update data jika validasi lolos
        $data = [
            'nama' => $nama,
            'jenis' => $jenis,
            'harga' => $harga,
            'stok' => $stok
        ];
        $this->model->perbarui($id, $data);
        
        // Regenerate token
        Csrf::regenerate();
        
        $this->pindah('index.php?page=produk');
    }

    public function hapus() {
        $id = $_GET['id'] ?? null;
        $this->model->hapus($id);
        $this->pindah('index.php?page=produk');
    }
}