<div class="booking-container">
  <div class="booking-header">
    <h2>Data Lapak</h2>
    <a href="index.php?page=lapak_tambah" class="add-booking-btn">+ Tambah Lapak</a>
    <a href="index.php?page=lapak_factory" class="btn">Generate Dummy Data</a>
  </div>

  <table class="booking-table">
    <tr>
      <th>ID</th>
      <th>Kode</th>
      <th>Pedagang</th>
      <th>Lokasi</th>
      <th>Biaya Sewa</th>
      <th>Aksi</th>
    </tr>
    <?php if(!empty($lapak)): ?>
      <?php foreach($lapak as $l): ?>
        <tr>
          <td><?= $l['id'] ?></td>
          <td><?= htmlspecialchars($l['kode_lapak']) ?></td>
          <td><?= htmlspecialchars($l['nama_pedagang'] ?? '-') ?></td>
          <td><?= htmlspecialchars($l['lokasi']) ?></td>
          <td><?= number_format($l['biaya_sewa'],0,',','.') ?></td>
          <td>
            <a href="index.php?page=lapak_ubah&id=<?= $l['id'] ?>" class="action-link">Ubah</a> |
            <a href="index.php?page=lapak_hapus&id=<?= $l['id'] ?>" class="action-link" onclick="return confirm('Hapus?')">Hapus</a>
          </td>
        </tr>
      <?php endforeach; ?>
    <?php else: ?>
      <tr>
        <td colspan="6">Belum ada data</td>
      </tr>
    <?php endif; ?>
  </table>
</div>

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

<style>
.booking-container {
    max-width: 900px;
    margin: 30px auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 8px #dde6fa;
    padding: 30px 40px 20px 40px;
}
.booking-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    margin-bottom: 18px;
}
.booking-header h2 {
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
.booking-table {
    width: 100%;
    border-collapse: collapse;
    margin-bottom: 18px;
}
.booking-table th, .booking-table td {
    border: 1px solid #bbdefb;
    padding: 10px 8px;
    text-align: center;
}
.booking-table th {
    background: #1976d2;
    color: #ffd600;
    font-weight: bold;
}
.booking-table tr:nth-child(even) {
    background: #e3f2fd;
}
.booking-table tr:hover {
    background: #fffde7;
}
.add-booking-btn {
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
.add-booking-btn:hover {
    background: #0d47a1;
    color: #fffde7;
}
.action-link {
    color: #d32f2f;
    text-decoration: none;
    font-weight: bold;
    transition: color 0.2s;
}
.action-link:hover {
    color: #ffd600;
    text-decoration: underline;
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
