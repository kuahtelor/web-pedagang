<?php
require_once __DIR__ . '/../model/User.php';

class AuthController {
  public function login() {
    include __DIR__ . '/../tampilan/auth/login.php';
  }

  public function authenticate() {
    if (session_status() === PHP_SESSION_NONE) {
      session_start();
    }
    $username = $_POST['username'];
    $password = $_POST['password'];

    $userModel = new User();
    $user = $userModel->getUserByUsername($username);

    if ($user && password_verify($password, $user['password'])) {
      $_SESSION['user'] = $user;

      // Pemisahan role
      switch ($user['role']) {
        case 'Admin':
          header("Location: index.php?page=admin_dashboard");
          break;
        case 'Manager':
          header("Location: index.php?page=manager_dashboard");
          break;
        case 'Staff':
          header("Location: index.php?page=staff_dashboard");
          break;
        default:
          echo "<script>alert('Role tidak dikenali!'); window.location='index.php?page=login';</script>";
          break;
      }
    } else {
      echo "<script>alert('Username atau password salah!'); window.location='index.php?page=login';</script>";
    }
  }

  public function logout() {
    session_start();
    session_destroy();
    header("Location: index.php?page=login");
  }
}
?>
