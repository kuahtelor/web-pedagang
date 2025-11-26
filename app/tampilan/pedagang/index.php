<?php
// ...existing code untuk pengambilan data $pedagang, $pagination, $search, dsb...
?>
<style>
.pedagang-container {
    max-width: 950px;
    margin: 30px auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px #dde6fa;
    padding: 30px 40px 20px 40px;
}
.pedagang-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
    flex-wrap: wrap;
}
.pedagang-header h2 {
    margin: 0;
    color: #0d47a1;
    font-size: 2rem;
    letter-spacing: 1px;
}
.badge {
    background: #ffd600;
    color: #0d47a1;
    border-radius: 12px;
    padding: 3px 12px;
    font-size: 1rem;
    margin-left: 10px;
    font-weight: bold;
}
.add-pedagang-btn {
    display: inline-block;
    background: #1976d2;
    color: #ffd600;
    padding: 8px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    margin-bottom: 12px;
    transition: background 0.2s;
    border: 2px solid #ffd600;
}
.add-pedagang-btn:hover {
    background: #0d47a1;
    color: #fffde7;
}
.recycle-btn {
    display: inline-block;
    background: #ffd600;
    color: #0d47a1;
    padding: 8px 18px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    margin-left: 10px;
    margin-bottom: 12px;
    transition: background 0.2s;
    border: 2px solid #1976d2;
}
.recycle-btn:hover {
    background: #ffe082;
    color: #0d47a1;
}
.pedagang-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 18px;
}
.pedagang-table th, .pedagang-table td {
    border: 1px solid #bbdefb;
    padding: 10px 8px;
    text-align: center;
}
.pedagang-table th {
    background: #1976d2;
    color: #ffd600;
    font-weight: bold;
}
.pedagang-table tr:nth-child(even) {
    background: #e3f2fd;
}
.pedagang-table tr:hover {
    background: #fffde7;
}
.action-link {
    color: #1976d2;
    text-decoration: none;
    font-weight: bold;
    margin: 0 4px;
    transition: color 0.2s;
}
.action-link:hover {
    color: #ffd600;
    text-decoration: underline;
}
.search-form {
    display: flex;
    align-items: center;
    margin-bottom: 18px;
    gap: 10px;
}
.search-input {
    padding: 7px 12px;
    border: 1.5px solid #1976d2;
    border-radius: 5px;
    font-size: 1rem;
    background: #e3f2fd;
    color: #0d47a1;
}
.search-btn {
    background: #ffd600;
    color: #0d47a1;
    border: none;
    padding: 7px 16px;
    border-radius: 5px;
    font-weight: bold;
    cursor: pointer;
    transition: background 0.2s, color 0.2s;
    border: 2px solid #1976d2;
}
.search-btn:hover {
    background: #1976d2;
    color: #ffd600;
}
.pagination {
    display: flex;
    justify-content: flex-end;
    gap: 5px;
    margin-top: 10px;
}
.pagination a, .pagination span {
    display: inline-block;
    padding: 6px 12px;
    border-radius: 4px;
    border: 2px solid #1976d2;
    color: #1976d2;
    text-decoration: none;
    font-weight: bold;
    background: #ffd600;
    transition: background 0.2s, color 0.2s;
}
.pagination a:hover {
    background: #1976d2;
    color: #ffd600;
}
.pagination .active {
    background: #1976d2;
    color: #ffd600;
    pointer-events: none;
    border: 2px solid #ffd600;
}
</style>

<div class="pedagang-container">
  <div class="pedagang-header">
    <div>
      <h2>Data Pedagang <span class="badge"><?= isset($pedagang) ? count($pedagang) : 0 ?></span></h2>
    </div>
    <div>
      <a href="index.php?page=pedagang_tambah" class="add-pedagang-btn">+ Tambah Pedagang</a>
      <a href="index.php?page=pedagang_recycle" class="recycle-btn">&#9851; Recycle Bin</a>
      <a href="index.php?page=pedagang_factory" class="btn">Generate Dummy Data</a>
    </div>
  </div>

  <form method="get" class="search-form" action="index.php">
    <input type="hidden" name="page" value="pedagang">
    <input type="text" name="q" class="search-input" placeholder="Cari nama/alamat/no hp..." value="<?= htmlspecialchars($_GET['q'] ?? '') ?>">
    <button type="submit" class="search-btn">Cari</button>
  </form>

  <table class="pedagang-table">
    <tr>
      <th>Nama</th>
      <th>Alamat</th>
      <th>No HP</th>
      <th>email</th>
      <th>Aksi</th>

    </tr>
    <?php if(!empty($pedagang)): foreach($pedagang as $p): ?>
      <tr>
        <td><?= htmlspecialchars($p['nama']) ?></td>
        <td><?= htmlspecialchars($p['alamat']) ?></td>
        <td><?= htmlspecialchars($p['no_hp']) ?></td>
        <td><?= htmlspecialchars($p['email']) ?></td>
        <td>
          <a href="index.php?page=pedagang_detail&id=<?= $p['id'] ?>" class="action-link">Detail</a>
          <a href="index.php?page=pedagang_ubah&id=<?= $p['id'] ?>" class="action-link">Ubah</a>
          <a href="index.php?page=pedagang_hapus&id=<?= $p['id'] ?>" class="action-link" onclick="return confirm('Hapus pedagang?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; else: ?>
      <tr>
        <td colspan="5" style="color:#888;">Belum ada data</td>
      </tr>
    <?php endif; ?>
  </table>

  <?php if(isset($pagination) && is_array($pagination) && count($pagination) > 0): ?>
    <div class="pagination">
      <?php foreach($pagination as $hal): ?>
        <?php if(!empty($hal['active'])): ?>
          <span class="active"><?= $hal['label'] ?></span>
        <?php else: ?>
          <a href="<?= htmlspecialchars($hal['url']) ?>"><?= $hal['label'] ?></a>
        <?php endif; ?>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>
