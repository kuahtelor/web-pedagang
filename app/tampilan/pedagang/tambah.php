<h2>Tambah Pedagang</h2>

<?php if (!empty($errors)): ?>
  <div style="color:red;">
    <ul>
      <?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="index.php?page=pedagang_simpan" method="post">
  
  <?php 
  // ✅ Tambahkan CSRF Token
  require_once __DIR__ . '/../../helpers/csrf.php';
  echo Csrf::field(); 
  ?>
  
  Nama:<br><input type="text" name="nama" required value="<?= htmlspecialchars($old['nama'] ?? '') ?>"><br>
  No HP:<br><input type="text" name="no_hp" required value="<?= htmlspecialchars($old['no_hp'] ?? '') ?>"><br>
  Email:<br><input type="email" name="email" value="<?= htmlspecialchars($old['email'] ?? '') ?>"><br>
  Alamat:<br><textarea name="alamat"><?= htmlspecialchars($old['alamat'] ?? '') ?></textarea><br><br>
  <button type="submit">Simpan</button>
  <a href="index.php?page=pedagang">Batal</a>
</form>