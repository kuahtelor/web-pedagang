<?php

require_once __DIR__ . '/../model/Lapak.php';
require_once __DIR__ . '/../helpers/Csrf.php'; // ✅ Tambahkan ini
require_once __DIR__ . '/DasarKontrol.php';

class LapakKontrol extends DasarKontrol {
    private $model;
    public function __construct() {
        $this->model = new Lapak();
    }

    public function index() {
        // Ambil parameter dari URL
        $q = $_GET['q'] ?? '';
        $sort = $_GET['sort'] ?? 'id';
        $dir = $_GET['dir'] ?? 'desc';
        $hal = isset($_GET['hal']) ? (int)$_GET['hal'] : 1;
        $per_page = 5;
        
        // Panggil method daftar dengan pagination
        $result = $this->model->daftar([
            'q' => $q,
            'sort' => $sort,
            'dir' => $dir,
            'page' => $hal,
            'per_page' => $per_page
        ]);
        
        // Extract data
        $data['lapak'] = $result['data'];
        $total = $result['total'];
        $currentPage = $result['page'];
        $perPage = $result['per_page'];
        
        // Hitung total halaman
        $total_halaman = max(1, ceil($total / $perPage));
        
        // Build pagination
        $pagination = [];
        
        // Previous Button
        if ($currentPage > 1) {
            $params = ['page' => 'lapak', 'hal' => $currentPage - 1];
            if ($q !== '') $params['q'] = $q;
            if ($sort !== 'id') $params['sort'] = $sort;
            if ($dir !== 'desc') $params['dir'] = $dir;
            
            $pagination[] = [
                'label' => '«',
                'url' => 'index.php?' . http_build_query($params),
                'active' => false
            ];
        }
        
        // Pagination dengan elipsis (maksimal 5 nomor)
        $start = max(1, $currentPage - 2);
        $end = min($total_halaman, $currentPage + 2);
        
        // First page
        if ($start > 1) {
            $params = ['page' => 'lapak', 'hal' => 1];
            if ($q !== '') $params['q'] = $q;
            if ($sort !== 'id') $params['sort'] = $sort;
            if ($dir !== 'desc') $params['dir'] = $dir;
            
            $pagination[] = [
                'label' => '1',
                'url' => 'index.php?' . http_build_query($params),
                'active' => false
            ];
            
            if ($start > 2) {
                $pagination[] = [
                    'label' => '...',
                    'url' => '#',
                    'active' => false
                ];
            }
        }
        
        // Middle pages
        for ($i = $start; $i <= $end; $i++) {
            $params = ['page' => 'lapak', 'hal' => $i];
            if ($q !== '') $params['q'] = $q;
            if ($sort !== 'id') $params['sort'] = $sort;
            if ($dir !== 'desc') $params['dir'] = $dir;
            
            $pagination[] = [
                'label' => (string)$i,
                'url' => 'index.php?' . http_build_query($params),
                'active' => ($i == $currentPage)
            ];
        }
        
        // Last page
        if ($end < $total_halaman) {
            if ($end < $total_halaman - 1) {
                $pagination[] = [
                    'label' => '...',
                    'url' => '#',
                    'active' => false
                ];
            }
            
            $params = ['page' => 'lapak', 'hal' => $total_halaman];
            if ($q !== '') $params['q'] = $q;
            if ($sort !== 'id') $params['sort'] = $sort;
            if ($dir !== 'desc') $params['dir'] = $dir;
            
            $pagination[] = [
                'label' => (string)$total_halaman,
                'url' => 'index.php?' . http_build_query($params),
                'active' => false
            ];
        }
        
        // Next Button
        if ($currentPage < $total_halaman) {
            $params = ['page' => 'lapak', 'hal' => $currentPage + 1];
            if ($q !== '') $params['q'] = $q;
            if ($sort !== 'id') $params['sort'] = $sort;
            if ($dir !== 'desc') $params['dir'] = $dir;
            
            $pagination[] = [
                'label' => '»',
                'url' => 'index.php?' . http_build_query($params),
                'active' => false
            ];
        }
        
        // Assign pagination ke data
        $data['pagination'] = $pagination;
        
        // Tampilkan view
        $this->tampilan('lapak/index', $data);
    }

    public function tambah() {
        $data['pedagang'] = $this->model->semuaPedagang();
        $this->tampilan('lapak/tambah', $data);
    }

    public function simpan() {
        // ✅ CSRF Protection
        Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
        
        $data = [
            'id_pedagang' => $_POST['id_pedagang'],
            'kode_lapak' => $_POST['kode_lapak'],
            'lokasi' => $_POST['lokasi'],
            'biaya_sewa' => $_POST['biaya_sewa']
        ];
        $this->model->tambah($data);
        
        // ✅ Regenerate token
        Csrf::regenerate();
        
        $this->pindah('index.php?page=lapak');
    }

    public function ubah() {
        $id = $_GET['id'] ?? null;
        $data['lapak'] = $this->model->cari($id);
        $data['pedagang'] = $this->model->semuaPedagang();
        $this->tampilan('lapak/ubah', $data);
    }

    public function perbarui() {
        // ✅ CSRF Protection
        Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
        
        $id = $_POST['id'];
        $data = [
            'id_pedagang' => $_POST['id_pedagang'],
            'kode_lapak' => $_POST['kode_lapak'],
            'lokasi' => $_POST['lokasi'],
            'biaya_sewa' => $_POST['biaya_sewa']
        ];
        $this->model->perbarui($id,$data);
        
        // ✅ Regenerate token
        Csrf::regenerate();
        
        $this->pindah('index.php?page=lapak');
    }

    public function hapus() {
        $id = $_GET['id'] ?? null;
        $this->model->hapus($id);
        $this->pindah('index.php?page=lapak');
    }
}