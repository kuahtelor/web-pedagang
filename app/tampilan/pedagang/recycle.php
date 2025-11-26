<h2>Recycle Bin - Pedagang (Data Terhapus)</h2>

<p>
  <a href="index.php?page=pedagang">← Kembali ke Daftar Pedagang</a>
</p>

<?php if (!empty($deleted)): ?>
<form action="index.php?page=pedagang_bulk_action" method="post" onsubmit="return confirm('Yakin ingin melakukan tindakan ini pada data terpilih?')">
  <input type="hidden" name="csrf_token" value="<?= htmlspecialchars(Csrf::token()) ?>">

  <table border="1" cellpadding="6" cellspacing="0">
    <thead>
      <tr>
        <th><input type="checkbox" id="checkAll" onclick="toggleAll(this)"></th>
        <th>ID</th>
        <th>Nama</th>
        <th>Email</th>
        <th>Tanggal Dihapus</th>
        <th>Aksi</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($deleted as $d): ?>
        <tr>
          <td><input type="checkbox" name="ids[]" value="<?= $d['id'] ?>"></td>
          <td><?= htmlspecialchars($d['id']) ?></td>
          <td><?= htmlspecialchars($d['nama']) ?></td>
          <td><?= htmlspecialchars($d['email']) ?></td>
          <td><?= htmlspecialchars($d['deleted_at']) ?></td>
          <td>
            <a href="index.php?page=pedagang_restore&id=<?= $d['id'] ?>">Restore</a> |
            <a href="index.php?page=pedagang_hapus_permanen&id=<?= $d['id'] ?>" onclick="return confirm('Hapus permanen data ini?')">Hapus Permanen</a>
          </td>
        </tr>
      <?php endforeach; ?>
    </tbody>
  </table>

  <br>
  <button type="submit" name="action" value="restore">Restore Terpilih</button>
  <button type="submit" name="action" value="delete" style="background-color:#c00;color:white;">Hapus Permanen Terpilih</button>
</form>

<script>
function toggleAll(source) {
  const checkboxes = document.querySelectorAll('input[name="ids[]"]');
  checkboxes.forEach(cb => cb.checked = source.checked);
}
</script>

<?php else: ?>
  <p><em>Tidak ada data pedagang yang dihapus.</em></p>
<?php endif; ?>
