<h2>Tambah Produk</h2>

<?php if (!empty($errors)): ?>
  <div style="color:red; background:#ffebee; padding:10px; border-radius:5px; margin-bottom:15px;">
    <strong>⚠️ Terjadi Kesalahan:</strong>
    <ul style="margin:5px 0;">
      <?php foreach($errors as $e): ?>
        <li><?= htmlspecialchars($e) ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="index.php?page=produk_simpan" method="post">
  
  <?php 
  require_once __DIR__ . '/../../helpers/Csrf.php';
  echo Csrf::field(); 
  ?>
  
  <label>Nama:</label><br>
  <input type="text" name="nama" value="<?= htmlspecialchars($old['nama'] ?? '') ?>" required><br>

  <label>Jenis:</label><br>
  <select name="jenis" required>
    <option value="" disabled <?= empty($old['jenis']) ? 'selected' : '' ?>>-- Pilih Jenis Produk --</option>
    <option value="Buah Segar" <?= ($old['jenis'] ?? '') === 'Buah Segar' ? 'selected' : '' ?>>Buah Segar</option>
    <option value="Olahan" <?= ($old['jenis'] ?? '') === 'Olahan' ? 'selected' : '' ?>>Olahan</option>
    <option value="Frozen" <?= ($old['jenis'] ?? '') === 'Frozen' ? 'selected' : '' ?>>Frozen</option>
  </select><br>

  <label>Harga:</label><br>
  <input type="number" name="harga" step="0.01" min="0" value="<?= htmlspecialchars($old['harga'] ?? '0') ?>" required><br>

  <label>Stok:</label><br>
  <input type="number" name="stok" min="0" value="<?= htmlspecialchars($old['stok'] ?? '0') ?>" required><br>
  <small style="color:#666;">* Stok tidak boleh negatif (minus)</small><br><br>

  <button type="submit">Simpan</button>
  <a href="index.php?page=produk">Batal</a>
</form>