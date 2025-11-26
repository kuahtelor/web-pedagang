<?php
require_once __DIR__ . '/../../config/Koneksi.php';

class Pedagang {
    private $db;

    public function __construct() {
        $this->db = Koneksi::ambilInstansi()->ambilKoneksi();
    }

    // ✅ Daftar pedagang aktif (tidak termasuk yang dihapus)
    public function daftar($params = []) {
        $q = $params['q'] ?? '';
        $sort = $params['sort'] ?? 'id';
        $dir = strtoupper($params['dir'] ?? 'DESC');
        $page = max(1, (int)($params['page'] ?? 1));
        $per_page = max(1, (int)($params['per_page'] ?? 5));
        $offset = ($page - 1) * $per_page;

        $allowed_sort = ['id','nama','email','no_hp','created_at'];
        if (!in_array($sort, $allowed_sort)) $sort = 'id';
        if (!in_array($dir, ['ASC','DESC'])) $dir = 'DESC';

        $sql = "FROM pedagang WHERE deleted_at IS NULL";
        $data = [];

        if (!empty($q)) {
            $sql .= " AND (nama LIKE :q OR email LIKE :q OR no_hp LIKE :q)";
            $data[':q'] = "%$q%";
        }

        // Hitung total
        $stmt = $this->db->prepare("SELECT COUNT(*) AS total $sql");
        $stmt->execute($data);
        $total = (int)$stmt->fetchColumn();

        // Ambil data
        $stmt = $this->db->prepare("SELECT * $sql ORDER BY $sort $dir LIMIT :offset, :per_page");
        foreach ($data as $k => $v) $stmt->bindValue($k, $v);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->bindValue(':per_page', $per_page, PDO::PARAM_INT);
        $stmt->execute();
        $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return [
            'data' => $rows,
            'total' => $total,
            'page' => $page,
            'per_page' => $per_page
        ];
    }

    // ✅ Tambah data baru
    public function tambah($data) {
        $sql = "INSERT INTO pedagang (nama, no_hp, email, alamat)
                VALUES (:nama, :no_hp, :email, :alamat)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($data);
    }

    // ✅ Cari pedagang by ID (termasuk yang terhapus)
    public function cari($id) {
        $stmt = $this->db->prepare("SELECT * FROM pedagang WHERE id = :id");
        $stmt->execute([':id' => $id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    }

    // ✅ Update data pedagang
    public function perbarui($id, $data) {
        $sql = "UPDATE pedagang SET 
                    nama = :nama,
                    no_hp = :no_hp,
                    email = :email,
                    alamat = :alamat,
                    updated_at = NOW()
                WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        $data['id'] = $id;
        return $stmt->execute($data);
    }

    // ✅ Soft delete (pindah ke recycle bin)
    public function hapus($id) {
        $sql = "UPDATE pedagang SET deleted_at = NOW() WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // ✅ Ambil semua data yang dihapus (recycle bin)
    public function recycleAll() {
        $stmt = $this->db->prepare("SELECT * FROM pedagang WHERE deleted_at IS NOT NULL ORDER BY deleted_at DESC");
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }

    // ✅ Restore satu data
    public function restore($id) {
        $sql = "UPDATE pedagang SET deleted_at = NULL WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([':id' => $id]);
    }

    // ✅ Restore banyak data sekaligus
    public function restoreBulk($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "UPDATE pedagang SET deleted_at = NULL WHERE id IN ($placeholders)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($ids);
    }

    // ✅ Hapus permanen satu data
    public function hapus_permanen($id) {
        $stmt = $this->db->prepare("DELETE FROM pedagang WHERE id = :id");
        return $stmt->execute([':id' => $id]);
    }

    // ✅ Hapus permanen banyak data sekaligus
    public function hapusPermanenBulk($ids) {
        if (empty($ids)) return false;
        $placeholders = implode(',', array_fill(0, count($ids), '?'));
        $sql = "DELETE FROM pedagang WHERE id IN ($placeholders)";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute($ids);
    }
}
