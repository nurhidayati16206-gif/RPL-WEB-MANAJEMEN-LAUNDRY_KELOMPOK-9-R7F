<?php
require 'koneksi.php'; wajib(['Pemilik']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus'])) {
        $id = (int)$_POST['hapus'];
        $c = $pdo->prepare('SELECT COUNT(*) FROM transaksi WHERE id_paket = ?'); $c->execute([$id]);
        if ($c->fetchColumn() > 0) flash('Paket dipakai transaksi, tidak bisa dihapus.', false);
        else { $pdo->prepare('DELETE FROM paket_layanan WHERE id_paket = ?')->execute([$id]); flash('Paket dihapus.'); }
    } else {
        $id = (int)($_POST['id'] ?? 0); $nama = trim($_POST['nama_paket']); $tarif = (float)$_POST['tarif_per_kg'];
        if ($nama === '' || $tarif <= 0) flash('Data tidak valid: nama paket dan tarif per kg (>0) wajib diisi.', false);
        elseif ($id) { $pdo->prepare('UPDATE paket_layanan SET nama_paket=?, tarif_per_kg=? WHERE id_paket=?')->execute([$nama, $tarif, $id]); flash('Paket diperbarui.'); }
        else { $pdo->prepare('INSERT INTO paket_layanan (nama_paket,tarif_per_kg) VALUES (?,?)')->execute([$nama, $tarif]); flash('Paket tersimpan.'); }
    }
    redirect('paket.php');
}
$e = ['id_paket' => 0, 'nama_paket' => '', 'tarif_per_kg' => ''];
if (isset($_GET['edit'])) { $s = $pdo->prepare('SELECT * FROM paket_layanan WHERE id_paket=?'); $s->execute([(int)$_GET['edit']]); $e = $s->fetch() ?: $e; }
$rows = $pdo->query('SELECT * FROM paket_layanan ORDER BY nama_paket')->fetchAll();
$judul = 'Paket/Tarif'; include 'header.php'; ?>
<div class="card"><h2><?= $e['id_paket'] ? 'Ubah' : 'Tambah' ?> Paket/Tarif</h2>
<form method="post"><input type="hidden" name="id" value="<?= $e['id_paket'] ?>"><div class="g">
<div><label>Nama paket</label><input name="nama_paket" value="<?= e($e['nama_paket']) ?>"></div>
<div><label>Tarif per kg (Rp)</label><input name="tarif_per_kg" type="number" min="1" step="any" value="<?= e($e['tarif_per_kg']) ?>"></div></div>
<button>Simpan</button> <?php if ($e['id_paket']): ?><a class="btn sec" href="paket.php">Batal</a><?php endif; ?></form></div>
<div class="card"><h2>Daftar Paket</h2><div class="tw"><table><tr><th>Paket</th><th>Tarif/kg</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['nama_paket']) ?></td><td><?= rp($r['tarif_per_kg']) ?></td><td>
<a class="btn sec" href="?edit=<?= $r['id_paket'] ?>">Ubah</a>
<form class="in" method="post" onsubmit="return confirm('Hapus paket ini?')"><button class="dng" name="hapus" value="<?= $r['id_paket'] ?>">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="3" class="mu">Belum ada paket</td></tr>'; ?></table></div></div>
<?php include 'footer.php';
