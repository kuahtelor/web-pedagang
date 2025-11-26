<?php
require_once __DIR__ . '/../../config/Koneksi.php';

class Lapak {
    private $db;

    public $id;
    public $id_pedagang;
    public $kode_lapak;
    public $lokasi;
    public $biaya_sewa;

    public function __construct() {
        $this->db = Koneksi::ambilInstansi()->ambilKoneksi();
    }

    public function daftar($opts = []) {
        $q = $opts['q'] ?? '';
        $allowedSort = ['id','kode_lapak','lokasi','biaya_sewa','nama_pedagang'];
        $sort = in_array($opts['sort'] ?? 'id', $allowedSort) ? $opts['sort'] : 'id';
        
        // Mapping untuk kolom yang ada di JOIN
        $sortColumn = $sort;
        if ($sort === 'nama_pedagang') {
            $sortColumn = 'p.nama';
        } else {
            $sortColumn = 'l.' . $sort;
        }
        
        $dir = strtolower($opts['dir'] ?? 'desc') === 'asc' ? 'ASC' : 'DESC';
        $page = max(1, (int)($opts['page'] ?? 1));
        $per_page = max(1, (int)($opts['per_page'] ?? 5));
        $offset = ($page - 1) * $per_page;
    
        $params = [];
        $where = " WHERE 1=1 ";
        if ($q !== '') {
            $where .= " AND (l.kode_lapak LIKE ? OR l.lokasi LIKE ? OR p.nama LIKE ?) ";
            $like = "%{$q}%";
            $params[] = $like;
            $params[] = $like;
            $params[] = $like;
        }
    
        // total
        $sqlTotal = "SELECT COUNT(*) AS cnt FROM lapak l LEFT JOIN pedagang p ON l.id_pedagang = p.id {$where}";
        $stmtTotal = $this->db->prepare($sqlTotal);
        $stmtTotal->execute($params);
        $totalRow = $stmtTotal->fetch();
        $total = $totalRow ? (int)$totalRow['cnt'] : 0;
    
        // query utama dengan JOIN
        $sql = "SELECT l.*, p.nama AS nama_pedagang 
                FROM lapak l 
                LEFT JOIN pedagang p ON l.id_pedagang = p.id 
                {$where} 
                ORDER BY {$sortColumn} {$dir} 
                LIMIT $per_page OFFSET $offset";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();
    
        return ['data'=>$data, 'total'=>$total, 'page'=>$page, 'per_page'=>$per_page];
    }

    public function semua() {
        $stmt = $this->db->query("SELECT l.*, p.nama AS nama_pedagang FROM lapak l LEFT JOIN pedagang p ON l.id_pedagang = p.id ORDER BY l.id DESC");
        return $stmt->fetchAll();
    }

    public function cari($id) {
        $stmt = $this->db->prepare("SELECT * FROM lapak WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    public function tambah($data) {
        $stmt = $this->db->prepare("INSERT INTO lapak (id_pedagang,kode_lapak,lokasi,biaya_sewa) VALUES (?,?,?,?)");
        return $stmt->execute([$data['id_pedagang'],$data['kode_lapak'],$data['lokasi'],$data['biaya_sewa']]);
    }

    public function perbarui($id,$data) {
        $stmt = $this->db->prepare("UPDATE lapak SET id_pedagang=?, kode_lapak=?, lokasi=?, biaya_sewa=? WHERE id=?");
        return $stmt->execute([$data['id_pedagang'],$data['kode_lapak'],$data['lokasi'],$data['biaya_sewa'],$id]);
    }

    public function hapus($id) {
        $stmt = $this->db->prepare("DELETE FROM lapak WHERE id=?");
        return $stmt->execute([$id]);
    }

    public function semuaPedagang() {
        $stmt = $this->db->query("SELECT id, nama FROM pedagang ORDER BY nama");
        return $stmt->fetchAll();
    }
    public function save() {
    $stmt = $this->db->prepare("INSERT INTO lapak (id_pedagang, kode_lapak, lokasi, biaya_sewa) VALUES (?, ?, ?, ?)");
    return $stmt->execute([
        $this->id_pedagang,
        $this->kode_lapak,
        $this->lokasi,
        $this->biaya_sewa
    ]);
}

}
