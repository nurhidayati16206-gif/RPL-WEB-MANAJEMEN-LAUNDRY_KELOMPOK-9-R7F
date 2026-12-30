<?php
require 'koneksi.php'; wajib(['Kasir']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['hapus'])) {
        $id = (int)$_POST['hapus'];
        $c = $pdo->prepare('SELECT COUNT(*) FROM transaksi WHERE id_pelanggan = ?'); $c->execute([$id]);
        if ($c->fetchColumn() > 0) flash('Pelanggan memiliki transaksi, tidak bisa dihapus.', false);
        else { $pdo->prepare('DELETE FROM pelanggan WHERE id_pelanggan = ?')->execute([$id]); flash('Pelanggan dihapus.'); }
    } else {
        $id = (int)($_POST['id'] ?? 0); $nama = trim($_POST['nama']); $hp = trim($_POST['no_hp']); $al = trim($_POST['alamat']);
        if ($nama === '' || !preg_match('/^[0-9+]{8,15}$/', $hp) || $al === '') flash('Data tidak valid: isi nama, no. HP (8-15 angka), dan alamat.', false);
        elseif ($id) { $pdo->prepare('UPDATE pelanggan SET nama=?, no_hp=?, alamat=? WHERE id_pelanggan=?')->execute([$nama, $hp, $al, $id]); flash('Data pelanggan diperbarui.'); }
        else { $pdo->prepare('INSERT INTO pelanggan (nama,no_hp,alamat) VALUES (?,?,?)')->execute([$nama, $hp, $al]); flash('Data pelanggan tersimpan.'); }
    }
    redirect('pelanggan.php');
}
$e = ['id_pelanggan' => 0, 'nama' => '', 'no_hp' => '', 'alamat' => ''];
if (isset($_GET['edit'])) { $s = $pdo->prepare('SELECT * FROM pelanggan WHERE id_pelanggan=?'); $s->execute([(int)$_GET['edit']]); $e = $s->fetch() ?: $e; }
$rows = $pdo->query('SELECT * FROM pelanggan ORDER BY nama')->fetchAll();
$judul = 'Data Pelanggan'; include 'header.php'; ?>
<div class="card"><h2><?= $e['id_pelanggan'] ? 'Ubah' : 'Tambah' ?> Pelanggan</h2>
<form method="post"><input type="hidden" name="id" value="<?= $e['id_pelanggan'] ?>"><div class="g">
<div><label>Nama</label><input name="nama" value="<?= e($e['nama']) ?>"></div>
<div><label>No. HP</label><input name="no_hp" value="<?= e($e['no_hp']) ?>"></div>
<div><label>Alamat</label><input name="alamat" value="<?= e($e['alamat']) ?>"></div></div>
<button>Simpan</button> <?php if ($e['id_pelanggan']): ?><a class="btn sec" href="pelanggan.php">Batal</a><?php endif; ?></form></div>
<div class="card"><h2>Daftar Pelanggan</h2><div class="tw"><table><tr><th>Nama</th><th>No. HP</th><th>Alamat</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td><?= e($r['nama']) ?></td><td><?= e($r['no_hp']) ?></td><td><?= e($r['alamat']) ?></td><td>
<a class="btn sec" href="?edit=<?= $r['id_pelanggan'] ?>">Ubah</a>
<form class="in" method="post" onsubmit="return confirm('Hapus pelanggan ini?')"><button class="dng" name="hapus" value="<?= $r['id_pelanggan'] ?>">Hapus</button></form></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="4" class="mu">Belum ada data</td></tr>'; ?></table></div></div>
<?php include 'footer.php';
