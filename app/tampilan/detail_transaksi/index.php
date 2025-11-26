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

<div class="booking-container">

  <div class="booking-header">
    <h2>Kelola Item Transaksi <span class="badge">#<?= $transaksi['id'] ?></span></h2>
    <a href="index.php?page=transaksi" class="add-booking-btn">⬅ Kembali ke Daftar Transaksi</a>
  </div>

  <h3 style="color:#1976d2;">Tambah Item</h3>
  <form action="index.php?page=detail_transaksi_simpan" method="post">
    <input type="hidden" name="id_transaksi" value="<?= $transaksi_id ?>">
    
    <label>Produk:</label><br>
    <select name="id_produk" required style="padding:6px; border:1px solid #90caf9; border-radius:5px; width:100%; margin-bottom:10px;">
      <option value="">- Pilih Produk -</option>
      <?php foreach($produk as $pr): ?>
        <option value="<?= $pr['id'] ?>" data-harga="<?= $pr['harga'] ?>">
          <?= htmlspecialchars($pr['nama']) ?> (Stok: <?= $pr['stok'] ?>)
        </option>
      <?php endforeach; ?>
    </select>

    <label>Jumlah:</label><br>
    <input type="number" name="jumlah" value="1" required style="padding:6px; border:1px solid #90caf9; border-radius:5px; width:100%; margin-bottom:10px;">

    <label>Harga per unit:</label><br>
    <input type="number" name="harga" step="0.01" required style="padding:6px; border:1px solid #90caf9; border-radius:5px; width:100%; margin-bottom:15px;">
    
    <button type="submit" class="add-booking-btn">+ Tambah Item</button>
  </form>

  <h3 style="color:#1976d2; margin-top:25px;">Daftar Item</h3>
  <table class="booking-table">
    <tr>
      <th>ID</th>
      <th>Produk</th>
      <th>Jumlah</th>
      <th>Harga</th>
      <th>Subtotal</th>
      <th>Aksi</th>
    </tr>
    <?php if(!empty($detail)): foreach($detail as $d): ?>
      <tr>
        <td><?= $d['id'] ?></td>
        <td><?= htmlspecialchars($d['nama_produk']) ?></td>
        <td><?= $d['jumlah'] ?></td>
        <td><?= number_format($d['harga'],0,',','.') ?></td>
        <td><?= number_format($d['subtotal'],0,',','.') ?></td>
        <td>
          <a href="index.php?page=detail_transaksi_hapus&id=<?= $d['id'] ?>&transaksi_id=<?= $transaksi_id ?>" 
             class="action-link" 
             onclick="return confirm('Hapus item?')">Hapus</a>
        </td>
      </tr>
    <?php endforeach; else: ?>
      <tr><td colspan="6">Belum ada item</td></tr>
    <?php endif; ?>
  </table>

  <p style="font-weight:bold; text-align:right; color:#0d47a1; font-size:1.1rem;">
    Total saat ini: Rp <?= number_format($transaksi['total'],0,',','.') ?>
  </p>

</div>
