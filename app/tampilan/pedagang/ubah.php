<h2>Ubah Pedagang</h2>

<?php if (!empty($errors)): ?>
  <div style="color:red;">
    <ul>
      <?php foreach($errors as $e): ?><li><?= htmlspecialchars($e) ?></li><?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?>

<form action="index.php?page=pedagang_perbarui" method="post">

  <?php 
  // ✅ Tambahkan CSRF Token
  require_once __DIR__ . '/../../helpers/Csrf.php';
  echo Csrf::field(); 
  ?>

  <input type="hidden" name="id" value="<?= $pedagang['id'] ?>">
  Nama:<br><input type="text" name="nama" required value="<?= htmlspecialchars($pedagang['nama']) ?>"><br>
  No HP:<br><input type="text" name="no_hp" required value="<?= htmlspecialchars($pedagang['no_hp']) ?>"><br>
  Email:<br><input type="email" name="email" value="<?= htmlspecialchars($pedagang['email']) ?>"><br>
  Alamat:<br><textarea name="alamat"><?= htmlspecialchars($pedagang['alamat']) ?></textarea><br><br>
  <button type="submit">Update</button>
  <a href="index.php?page=pedagang">Batal</a>
</form>
