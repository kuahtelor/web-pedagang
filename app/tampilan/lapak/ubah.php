<h2>Ubah Lapak</h2>
<form action="index.php?page=lapak_perbarui" method="post">
  
  <?php 
  // ✅ Tambahkan CSRF Token
  require_once __DIR__ . '/../../helpers/Csrf.php';
  echo Csrf::field(); 
  ?>
  
  <input type="hidden" name="id" value="<?= $lapak['id'] ?>">
  Pedagang:<br>
  <select name="id_pedagang" required>
    <?php foreach($pedagang as $p): ?>
      <option value="<?= $p['id'] ?>" <?= $p['id']==$lapak['id_pedagang'] ? 'selected' : '' ?>><?= htmlspecialchars($p['nama']) ?></option>
    <?php endforeach; ?>
  </select><br>
  Kode Lapak:<br><input type="text" name="kode_lapak" value="<?= htmlspecialchars($lapak['kode_lapak']) ?>" required><br>
  Lokasi:<br><input type="text" name="lokasi" value="<?= htmlspecialchars($lapak['lokasi']) ?>" required><br>
  Biaya Sewa:<br><input type="number" name="biaya_sewa" step="0.01" value="<?= $lapak['biaya_sewa'] ?>" required><br><br>
  <button type="submit">Update</button>
  <a href="index.php?page=lapak">Batal</a>
</form>