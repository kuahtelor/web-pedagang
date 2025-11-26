<h2>Detail Transaksi #<?= $transaksi['id'] ?></h2>
<p>Pedagang ID: <?= $transaksi['id_pedagang'] ?> — Lapak ID: <?= $transaksi['id_lapak'] ?></p>
<p>Total: <?= number_format($transaksi['total'],0,',','.') ?></p>
<p><a href="index.php?page=transaksi">Kembali</a> | <a href="index.php?page=detail_transaksi&transaksi_id=<?= $transaksi['id'] ?>">Kelola Item</a></p>
