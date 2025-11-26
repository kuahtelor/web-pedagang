<h2>Tambah Lapak</h2>
<form action="index.php?page=lapak_simpan" method="post">
  
  <?php 
  // ✅ Tambahkan CSRF Token
  require_once __DIR__ . '/../../helpers/Csrf.php';
  echo Csrf::field(); 
  ?>
  
  Pedagang:<br>
  <select name="id_pedagang" required>
    <option value="">- Pilih -</option>
    <?php foreach($pedagang as $p): ?>
      <option value="<?= $p['id'] ?>"><?= htmlspecialchars($p['nama']) ?></option>
    <?php endforeach; ?>
  </select><br>
  Kode Lapak:<br><input type="text" name="kode_lapak" required><br>
  Lokasi:<br><input type="text" name="lokasi" required><br>
  Biaya Sewa:<br><input type="number" name="biaya_sewa" step="0.01" required><br><br>
  <button type="submit">Simpan</button>
  <a href="index.php?page=lapak">Batal</a>
</form>