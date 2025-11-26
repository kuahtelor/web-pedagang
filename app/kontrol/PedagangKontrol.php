        <?php
        require_once __DIR__ . '/../model/Pedagang.php';
        require_once __DIR__ . '/../helpers/Csrf.php';
        require_once __DIR__ . '/../helpers/Validator.php';
        require_once __DIR__ . '/../helpers/Helper.php';
        require_once __DIR__ . '/DasarKontrol.php';

        class PedagangKontrol extends DasarKontrol {
            private $model;

            public function __construct() {
                $this->model = new Pedagang();
            }

            public function index() {
                $q = $_GET['q'] ?? '';
                $sort = $_GET['sort'] ?? 'id';
                $dir = $_GET['dir'] ?? 'desc';
                $hal = isset($_GET['hal']) && (int)$_GET['hal'] > 0 ? (int)$_GET['hal'] : 1;
                $per_page = 5;
            
                $res = $this->model->daftar([
                    'q' => $q,
                    'sort' => $sort,
                    'dir' => $dir,
                    'page' => $hal,       
                    'per_page' => $per_page
                ]);
            
                $data = [
                    'pedagang' => $res['data'],
                    'total' => $res['total'],
                    'page' => $res['page'],      
                    'per_page' => $res['per_page'],
                    'q' => $q,
                    'sort' => $sort,
                    'dir' => $dir
                ];

                // Pagination
                $total_halaman = max(1, ceil($data['total'] / $data['per_page']));
                $pagination = [];
                for ($i = 1; $i <= $total_halaman; $i++) {
                    $params = [
                        'page' => 'pedagang',
                        'hal' => $i
                    ];
                    if ($q !== '') $params['q'] = $q;
                    if ($sort !== '') $params['sort'] = $sort;
                    if ($dir !== '') $params['dir'] = $dir;
                    $url = 'index.php?' . http_build_query($params);
                    $pagination[] = [
                        'label' => $i,
                        'url' => $url,
                        'active' => ($i == $hal)
                    ];
                }
                $data['pagination'] = $pagination;

                // 🧹 Auto hapus data lama (>30 hari)
                // $this->model->autoDeleteOld();

                $this->tampilan('pedagang/index', $data);
            }

            public function tambah() {
                $this->tampilan('pedagang/tambah', ['errors'=>[],'old'=>[]]);
            }

            public function simpan() {
                Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
                $db = Koneksi::ambilInstansi()->ambilKoneksi();
                $validator = new Validator($_POST, $db);
                
                $validator->field('nama')
                        ->required('Nama wajib diisi')
                        ->minLength(3, 'Nama minimal 3 karakter')
                        ->maxLength(255, 'Nama maksimal 255 karakter');
                $validator->field('no_hp')
                        ->required('No HP wajib diisi')
                        ->minLength(10, 'No HP minimal 10 digit')
                        ->maxLength(15, 'No HP maksimal 15 digit')
                        ->pattern('/^[0-9+\-\s]+$/', 'No HP hanya boleh berisi angka, +, - atau spasi');
                $validator->field('email')
                        ->email('Format email tidak valid')
                        ->unique('pedagang', 'email', null, 'Email sudah terdaftar');
                
                if ($validator->fails()) {
                    $this->tampilan('pedagang/tambah', [
                        'errors' => $validator->errors(),
                        'old' => $_POST
                    ]);
                    return;
                }

                $data = [
                    'nama' => Helper::normalizeNama($_POST['nama']),
                    'no_hp' => Helper::normalizeHp($_POST['no_hp']),
                    'email' => Helper::normalizeEmail($_POST['email']),
                    'alamat' => Helper::sanitize($_POST['alamat'] ?? '')
                ];
                $this->model->tambah($data);
                Csrf::regenerate();
                $this->pindah('index.php?page=pedagang');
            }

            public function ubah() {
                $id = $_GET['id'] ?? null;
                $pedagang = $this->model->cari($id);
                if (!$pedagang) {
                    $this->pindah('index.php?page=pedagang');
                }
                $this->tampilan('pedagang/ubah', ['pedagang'=>$pedagang,'errors'=>[]]);
            }

            public function perbarui() {
                Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
                $id = $_POST['id'] ?? null;
                $db = Koneksi::ambilInstansi()->ambilKoneksi();
                $validator = new Validator($_POST, $db);
                
                $validator->field('nama')
                        ->required('Nama wajib diisi')
                        ->minLength(3, 'Nama minimal 3 karakter')
                        ->maxLength(255, 'Nama maksimal 255 karakter');
                $validator->field('no_hp')
                        ->required('No HP wajib diisi')
                        ->minLength(10, 'No HP minimal 10 digit')
                        ->maxLength(15, 'No HP maksimal 15 digit')
                        ->pattern('/^[0-9+\-\s]+$/', 'No HP hanya boleh berisi angka, +, - atau spasi');
                $validator->field('email')
                        ->email('Format email tidak valid')
                        ->unique('pedagang', 'email', $id, 'Email sudah dipakai pedagang lain');
                
                if ($validator->fails()) {
                    $pedagang = $this->model->cari($id);
                    $pedagang['nama'] = $_POST['nama'];
                    $pedagang['no_hp'] = $_POST['no_hp'];
                    $pedagang['email'] = $_POST['email'];
                    $pedagang['alamat'] = $_POST['alamat'];
                    
                    $this->tampilan('pedagang/ubah', [
                        'pedagang' => $pedagang,
                        'errors' => $validator->errors()
                    ]);
                    return;
                }

                $data = [
                    'nama' => trim($_POST['nama']),
                    'no_hp' => trim($_POST['no_hp']),
                    'email' => trim($_POST['email']),
                    'alamat' => trim($_POST['alamat'] ?? '')
                ];
                $this->model->perbarui($id, $data);
                Csrf::regenerate();
                $this->pindah('index.php?page=pedagang');
            }

            // ✅ Soft delete
            public function hapus() {
                $id = $_GET['id'] ?? null;
                $this->model->hapus($id);
                $this->pindah('index.php?page=pedagang');
            }

            // ✅ Halaman recycle bin
            public function recycle() {
                $data['deleted'] = $this->model->recycleAll();
                $this->tampilan('pedagang/recycle', $data);
            }

            // ✅ Restore 1 data
            public function restore() {
                $id = $_GET['id'] ?? null;
                $this->model->restore($id);
                $this->pindah('index.php?page=pedagang_recycle');
            }

            // ✅ Restore banyak data
            public function restore_bulk() {
                $ids = $_POST['ids'] ?? [];
                $this->model->restoreBulk($ids);
                $this->pindah('index.php?page=pedagang_recycle');
            }

            // ✅ Hapus permanen 1 data
            public function hapus_permanen() {
                $id = $_GET['id'] ?? null;
                $this->model->hapus_permanen($id);
                $this->pindah('index.php?page=pedagang_recycle');
            }

            public function bulk_action() {
            Csrf::verifyOrFail($_POST['csrf_token'] ?? '');
            $action = $_POST['action'] ?? '';
            $ids = $_POST['ids'] ?? [];

            if (empty($ids)) {
                $this->pindah('index.php?page=pedagang_recycle');
                return;
            }

            if ($action === 'restore') {
                $this->model->restoreBulk($ids);
            } elseif ($action === 'delete') {
                $this->model->hapusPermanenBulk($ids);
            }

            $this->pindah('index.php?page=pedagang_recycle');
        }


            // ✅ Hapus permanen banyak data
            public function hapus_permanen_bulk() {
                $ids = $_POST['ids'] ?? [];
                $this->model->hapusPermanenBulk($ids);
                $this->pindah('index.php?page=pedagang_recycle');
            }

            public function detail() {
                $id = $_GET['id'] ?? null;
                $data['pedagang'] = $this->model->cari($id);
                $this->tampilan('pedagang/detail', $data);
            }
        }
