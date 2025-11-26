<h2>Buat Transaksi Baru</h2>
<form action="index.php?page=transaksi_simpan" method="post">
  Pedagang:<br>
  <select name="id_pedagang" required>
    <option value="">- Pilih -</option>
    <?php foreach($pedagang as $p): ?>
      <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
    <?php endforeach; ?>
  </select><br>
  Lapak:<br>
  <select name="id_lapak" required>
    <option value="">- Pilih -</option>
    <?php foreach($lapak as $l): ?>
      <option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['kode_lapak']) ?> (<?= htmlspecialchars($l['lokasi']) ?>)</option>
    <?php endforeach; ?>
  </select><br>
  Keterangan:<br><input type="text" name="keterangan"><br><br>
  <button type="submit">Buat</button>
  <a href="index.php?page=transaksi">Batal</a>
</form>
