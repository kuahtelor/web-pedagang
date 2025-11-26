<?php
require_once __DIR__ . '/../../config/Koneksi.php';
require_once __DIR__ . '/../config/Database.php'; // Pastikan path ini benar

class User {
  private $db;

  public function __construct() {
    $database = new Database();
    $this->db = $database->connect(); // Simpan koneksi PDO
  }

  public function getUserByUsername($username) {
    $query = "SELECT * FROM users WHERE username = :username";
    $stmt = $this->db->prepare($query); // Gunakan koneksi PDO
    $stmt->bindParam(':username', $username);
    $stmt->execute();
    return $stmt->fetch(PDO::FETCH_ASSOC);
  }
}
?>
