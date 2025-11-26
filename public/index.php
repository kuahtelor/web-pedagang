<?php
session_start();
ini_set('display_errors', 1);
error_reporting(E_ALL);

date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/../app/helpers/csrf.php';
// lanjutkan include controller, routing, dsb.

// Periksa apakah pengguna sudah login
if (!isset($_SESSION['user'])) {
    // Jika belum login, arahkan ke halaman login
    $_GET['page'] = 'login';
}

// Tangani routing berdasarkan parameter 'page'
$page = $_GET['page'] ?? 'dashboard';

include_once __DIR__ . '/../app/tampilan/layout/kepala.php';

switch ($page) {

    case 'home':
        echo "<div style='text-align:center; margin-top:30px;'><h2>Selamat datang — Sistem Manajemen Pedagang Pisang</h2></div>";
        break;

    case 'login':
    require_once __DIR__ . '/../app/kontrol/AuthController.php';
    $controller = new AuthController();
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
      $controller->authenticate();
    } else {
      $controller->login();
    }
    break;

  case 'logout':
    require_once __DIR__ . '/../app/kontrol/AuthController.php';
    $controller = new AuthController();
    $controller->logout();
    break;

  case 'dashboard':
    require_once __DIR__ . '/../app/kontrol/DashboardController.php';
    $controller = new DashboardController();
    $controller->index();
    break;

    case 'pedagang': 
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php'; 
    (new PedagangKontrol())->index(); 
    break;

case 'pedagang_tambah': 
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php'; 
    (new PedagangKontrol())->tambah(); 
    break; 

case 'pedagang_simpan': 
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php'; 
    (new PedagangKontrol())->simpan(); 
    break; 

case 'pedagang_ubah': 
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php'; 
    (new PedagangKontrol())->ubah(); 
    break; 

case 'pedagang_perbarui': 
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php'; 
    (new PedagangKontrol())->perbarui(); 
    break; 

case 'pedagang_hapus': 
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php'; 
    (new PedagangKontrol())->hapus(); 
    break; 

case 'pedagang_detail': 
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php'; 
    (new PedagangKontrol())->detail(); 
    break;

case 'pedagang_recycle':
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php';
    (new PedagangKontrol())->recycle();
    break;

case 'pedagang_restore':
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php';
    (new PedagangKontrol())->restore();
    break;

case 'pedagang_hapus_permanen':
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php';
    (new PedagangKontrol())->hapus_permanen();
    break;

case 'pedagang_bulk_action':
    require_once __DIR__ . '/../app/kontrol/PedagangKontrol.php';
    (new PedagangKontrol())->bulk_action();
    break;

case 'pedagang_factory':
    require_once __DIR__ . '/../app/factory/PedagangFactory.php';
    PedagangFactory::create(10);
    echo "10 data pedagang berhasil dibuat!";
    break;



    // case 'booking':
    //     require_once __DIR__ . '/../app/kontrol/BookingKontrol.php';
    //     (new BookingKontrol())->index();
    //     break;
    case 'booking_tambah':
        require_once __DIR__ . '/../app/kontrol/BookingKontrol.php';
        (new BookingKontrol())->tambah();
        break;
    case 'booking_simpan':
        require_once __DIR__ . '/../app/kontrol/BookingKontrol.php';
        (new BookingKontrol())->simpan();
        break;
    case 'booking_hapus':
        require_once __DIR__ . '/../app/kontrol/BookingKontrol.php';
        (new BookingKontrol())->hapus();
        break;
        

    case 'lapak':
        require_once __DIR__ . '/../app/kontrol/LapakKontrol.php';
        (new LapakKontrol())->index();
        break;
    case 'lapak_tambah':
        require_once __DIR__ . '/../app/kontrol/LapakKontrol.php';
        (new LapakKontrol())->tambah();
        break;
    case 'lapak_simpan':
        require_once __DIR__ . '/../app/kontrol/LapakKontrol.php';
        (new LapakKontrol())->simpan();
        break;
    case 'lapak_ubah':
        require_once __DIR__ . '/../app/kontrol/LapakKontrol.php';
        (new LapakKontrol())->ubah();
        break;
    case 'lapak_perbarui':
        require_once __DIR__ . '/../app/kontrol/LapakKontrol.php';
        (new LapakKontrol())->perbarui();
        break;
    case 'lapak_hapus':
        require_once __DIR__ . '/../app/kontrol/LapakKontrol.php';
        (new LapakKontrol())->hapus();
        break;

    case 'lapak_factory':
    require_once __DIR__ . '/../app/factory/LapakFactory.php';
    LapakFactory::createMany(10);
    echo "10 data lapak berhasil dibuat!";
    break;

    case 'produk':
        require_once __DIR__ . '/../app/kontrol/ProdukKontrol.php';
        (new ProdukKontrol())->index();
        break;
    case 'produk_tambah':
        require_once __DIR__ . '/../app/kontrol/ProdukKontrol.php';
        (new ProdukKontrol())->tambah();
        break;
    case 'produk_simpan':
        require_once __DIR__ . '/../app/kontrol/ProdukKontrol.php';
        (new ProdukKontrol())->simpan();
        break;
    case 'produk_ubah':
        require_once __DIR__ . '/../app/kontrol/ProdukKontrol.php';
        (new ProdukKontrol())->ubah();
        break;
    case 'produk_perbarui':
        require_once __DIR__ . '/../app/kontrol/ProdukKontrol.php';
        (new ProdukKontrol())->perbarui();
        break;
    case 'produk_hapus':
        require_once __DIR__ . '/../app/kontrol/ProdukKontrol.php';
        (new ProdukKontrol())->hapus();
        break;

    case 'transaksi':
        require_once __DIR__ . '/../app/kontrol/TransaksiKontrol.php';
        (new TransaksiKontrol())->index();
        break;
    case 'transaksi_tambah':
        require_once __DIR__ . '/../app/kontrol/TransaksiKontrol.php';
        (new TransaksiKontrol())->tambah();
        break;
    case 'transaksi_simpan':
        require_once __DIR__ . '/../app/kontrol/TransaksiKontrol.php';
        (new TransaksiKontrol())->simpan();
        break;
    case 'transaksi_hapus':
        require_once __DIR__ . '/../app/kontrol/TransaksiKontrol.php';
        (new TransaksiKontrol())->hapus();
        break;
    case 'transaksi_detail':
        require_once __DIR__ . '/../app/kontrol/TransaksiKontrol.php';
        (new TransaksiKontrol())->detail();
        break;

    case 'detail_transaksi':
        require_once __DIR__ . '/../app/kontrol/DetailTransaksiKontrol.php';
        (new DetailTransaksiKontrol())->index();
        break;
    case 'detail_transaksi_simpan':
        require_once __DIR__ . '/../app/kontrol/DetailTransaksiKontrol.php';
        (new DetailTransaksiKontrol())->simpan();
        break;
    case 'detail_transaksi_hapus':
        require_once __DIR__ . '/../app/kontrol/DetailTransaksiKontrol.php';
        (new DetailTransaksiKontrol())->hapus();
        break;

    default:
        echo "<p>Halaman tidak ditemukan.</p>";
        break;


}

include_once __DIR__ . '/../app/tampilan/layout/kaki.php';
?>
