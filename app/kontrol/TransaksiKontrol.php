<?php
require_once __DIR__ . '/../model/Transaksi.php';
require_once __DIR__ . '/../model/Lapak.php';
require_once __DIR__ . '/../model/Pedagang.php';
require_once __DIR__ . '/DasarKontrol.php';

class TransaksiKontrol extends DasarKontrol {
    private $model;
    private $lapakModel;
    private $pedagangModel;

    public function __construct() {
        $this->model = new Transaksi();
        $this->lapakModel = new Lapak();
        $this->pedagangModel = new Pedagang();
    }

    public function index() {
        $data['transaksi'] = $this->model->semua();
        $this->tampilan('transaksi/index', $data);
    }

    public function tambah() {
        // untuk membuat transaksi baru pilih pedagang dan lapak
        $data['pedagang'] = $this->pedagangModel->semua();
        $data['lapak'] = $this->lapakModel->semua();
        $this->tampilan('transaksi/tambah', $data);
    }

    public function simpan() {
        $data = [
            'id_pedagang' => $_POST['id_pedagang'] ?? null,
            'id_lapak' => $_POST['id_lapak'] ?? null,
            'total' => 0,
            'keterangan' => $_POST['keterangan'] ?? ''
        ];
        $idBaru = $this->model->tambah($data);
        $this->pindah("index.php?page=detail_transaksi&transaksi_id={$idBaru}");
    }

    public function hapus() {
        $id = $_GET['id'] ?? null;
        $this->model->hapus($id);
        $this->pindah('index.php?page=transaksi');
    }

    public function detail() {
        $id = $_GET['id'] ?? null;
        $data['transaksi'] = $this->model->cari($id);
        $this->tampilan('transaksi/detail', $data);
    }
}
