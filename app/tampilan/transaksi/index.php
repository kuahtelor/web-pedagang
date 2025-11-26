<div class="booking-container">
  <div class="booking-header">
    <h2>Data Transaksi</h2>
  </div>

  <a href="index.php?page=transaksi_tambah" class="add-booking-btn">+ Buat Transaksi</a>

  <table class="booking-table">
    <tr>
      <th>ID</th>
      <th>Pedagang</th>
      <th>Lapak</th>
      <th>Total</th>
      <th>Tanggal</th>
      <th>Aksi</th>
    </tr>
    <?php if(!empty($transaksi)): foreach($transaksi as $t): ?>
      <tr>
        <td><?= $t['id'] ?></td>
        <td><?= htmlspecialchars($t['nama_pedagang'] ?? '-') ?></td>
        <td><?= htmlspecialchars($t['kode_lapak'] ?? '-') ?></td>
        <td>Rp <?= number_format($t['total'],0,',','.') ?></td>
        <td><?= htmlspecialchars($t['tanggal'] ?? '-') ?></td>
        <td>
          <a href="index.php?page=detail_transaksi&transaksi_id=<?= $t['id'] ?>" class="action-link" style="color:#1976d2;">Detail</a> |
          <a href="index.php?page=transaksi_hapus&id=<?= $t['id'] ?>" class="action-link" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; else: ?>
      <tr><td colspan="6">Belum ada data transaksi</td></tr>
    <?php endif; ?>
  </table>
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
