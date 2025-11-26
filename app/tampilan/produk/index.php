<div class="booking-container">
  <div class="booking-header">
    <h2>Data Produk</h2>
  </div>

  <a href="index.php?page=produk_tambah" class="add-booking-btn">+ Tambah Produk</a>

  <table class="booking-table">
    <tr>
      <th>ID</th>
      <th>Nama</th>
      <th>Jenis</th>
      <th>Harga</th>
      <th>Stok</th>
      <th>Aksi</th>
    </tr>
    <?php if(!empty($produk)): foreach($produk as $pr): ?>
      <tr>
        <td><?= $pr['id'] ?></td>
        <td><?= htmlspecialchars($pr['nama']) ?></td>
        <td><?= htmlspecialchars($pr['jenis']) ?></td>
        <td>Rp <?= number_format($pr['harga'],0,',','.') ?></td>
        <td><?= $pr['stok'] ?></td>
        <td>
          <a href="index.php?page=produk_ubah&id=<?= $pr['id'] ?>" class="action-link" style="color:#1976d2;">Ubah</a> |
          <a href="index.php?page=produk_hapus&id=<?= $pr['id'] ?>" class="action-link" onclick="return confirm('Hapus data ini?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; else: ?>
      <tr><td colspan="6">Belum ada data produk</td></tr>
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
</style>
