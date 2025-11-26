<?php
class DashboardController {
  public function index() {
    session_start();
    if (!isset($_SESSION['user'])) {
      header("Location: index.php?page=login");
      exit;
    }

    $role = $_SESSION['user']['role'];
    switch ($role) {
      case 'admin':
        include 'app/views/dashboard/admin.php';
        break;
      case 'pedagang':
        include 'app/views/dashboard/pedagang.php';
        break;
      case 'pelanggan':
        include 'app/views/dashboard/pelanggan.php';
        break;
    }
  }
}
?>
