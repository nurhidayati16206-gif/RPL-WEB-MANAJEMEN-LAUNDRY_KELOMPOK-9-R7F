<?php
require 'koneksi.php'; wajib(['Staf Operasional', 'Pemilik']);
$staf = $_SESSION['u']['peran'] === 'Staf Operasional';
if ($staf && $_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = (int)$_POST['id']; $baru = $_POST['status'] ?? '';
    $s = $pdo->prepare('SELECT status_pengerjaan FROM transaksi WHERE id_transaksi=?'); $s->execute([$id]); $cur = $s->fetchColumn();
    if ($cur === false) flash('Transaksi tidak ditemukan.', false);
    elseif (array_search($baru, STATUS, true) !== array_search($cur, STATUS, true) + 1) flash('Tahap tidak berurutan: Diterima → Dicuci → Disetrika → Selesai.', false);
    else { $pdo->prepare('UPDATE transaksi SET status_pengerjaan=? WHERE id_transaksi=?')->execute([$baru, $id]); flash("Status diperbarui: $baru"); }
    redirect('status.php');
}
$rows = $pdo->query('SELECT t.*, p.nama, k.nama_paket FROM transaksi t JOIN pelanggan p USING(id_pelanggan) JOIN paket_layanan k USING(id_paket) ORDER BY id_transaksi DESC')->fetchAll();
$judul = 'Status Pengerjaan'; include 'header.php'; ?>
<div class="card"><h2>Status Pengerjaan Cucian</h2><div class="tw"><table>
<tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Paket</th><th>Berat</th><th>Status</th><?= $staf ? '<th>Tahap baru</th>' : '' ?></tr>
<?php foreach ($rows as $r): ?><tr><td>#<?= $r['id_transaksi'] ?></td><td><?= $r['tanggal_masuk'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['nama_paket']) ?></td><td><?= (float)$r['berat'] ?> kg</td><td><span class="badge"><?= $r['status_pengerjaan'] ?></span></td>
<?php if ($staf): ?><td><form class="in" method="post"><input type="hidden" name="id" value="<?= $r['id_transaksi'] ?>">
<select name="status" style="width:auto"><?php foreach (STATUS as $s): ?><option <?= $s === $r['status_pengerjaan'] ? 'selected' : '' ?>><?= $s ?></option><?php endforeach; ?></select> <button>Perbarui</button></form></td><?php endif; ?></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="7" class="mu">Belum ada transaksi</td></tr>'; ?></table></div></div>
<?php include 'footer.php';
