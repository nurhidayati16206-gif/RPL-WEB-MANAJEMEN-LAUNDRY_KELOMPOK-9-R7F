<?php
require 'koneksi.php'; wajib(['Kasir']);
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pel = (int)$_POST['pelanggan']; $pk = (int)$_POST['paket']; $berat = (float)str_replace(',', '.', $_POST['berat']);
    $met = $_POST['metode'] ?? '';
    $s = $pdo->prepare('SELECT tarif_per_kg, satuan FROM paket_layanan WHERE id_paket=?'); $s->execute([$pk]); $pr = $s->fetch(); $tarif = $pr ? $pr['tarif_per_kg'] : false;
    $c = $pdo->prepare('SELECT COUNT(*) FROM pelanggan WHERE id_pelanggan=?'); $c->execute([$pel]);
    if (!$c->fetchColumn() || $tarif === false || $berat <= 0 || ($pr['satuan'] === 'pcs' && floor($berat) != $berat) || !in_array($met, ['Tunai', 'Transfer manual'])) {
        flash('Data tidak valid: pilih pelanggan, paket, isi berat/jumlah (>0; pcs harus bilangan bulat) dan metode pembayaran.', false);
    } else {
        $pdo->prepare("INSERT INTO transaksi (tanggal_masuk,berat,total_biaya,metode_pembayaran,status_pengerjaan,id_pelanggan,id_paket,id_kasir) VALUES (CURDATE(),?,?,?,'Diterima',?,?,?)")
            ->execute([$berat, $tarif * $berat, $met, $pel, $pk, $_SESSION['u']['id']]);
        flash('Transaksi tersimpan dengan status Diterima.');
    }
    redirect('transaksi.php');
}
$pelanggan = $pdo->query('SELECT * FROM pelanggan ORDER BY nama')->fetchAll();
$paket = $pdo->query('SELECT * FROM paket_layanan ORDER BY nama_paket')->fetchAll();
$judul = 'Transaksi'; include 'header.php'; ?>
<div class="card"><h2>Transaksi Baru</h2>
<?php if (!$pelanggan || !$paket): ?><p class="mu">Pelanggan atau paket belum tersedia. Tambahkan pelanggan di menu Data Pelanggan atau minta pemilik menambah tarif.</p>
<?php else: ?><form method="post"><div class="g">
<div><label>Pelanggan</label><select name="pelanggan"><?php foreach ($pelanggan as $p): ?><option value="<?= $p['id_pelanggan'] ?>"><?= e($p['nama']) ?></option><?php endforeach; ?></select></div>
<div><label>Paket layanan</label><select name="paket" id="paket"><?php foreach ($paket as $p): ?><option value="<?= $p['id_paket'] ?>" data-tarif="<?= $p['tarif_per_kg'] ?>" data-satuan="<?= e($p['satuan']) ?>"><?= e($p['nama_paket']) ?> - <?= rp($p['tarif_per_kg']) ?>/<?= e($p['satuan']) ?></option><?php endforeach; ?></select></div>
<div><label id="lblJumlah">Berat (kg)</label><input name="berat" id="berat" type="number" min="0.1" step="0.1"></div>
<div><label>Pembayaran</label><select name="metode"><option>Tunai</option><option>Transfer manual</option></select></div></div>
<p>Total biaya (tarif × berat/jumlah): <span class="tot" id="total">Rp0</span></p><button>Simpan Transaksi</button></form>
<script>
const f=()=>{const o=document.querySelector('#paket option:checked'),t=+o.dataset.tarif,pcs=o.dataset.satuan==='pcs',inp=document.getElementById('berat'),b=parseFloat(inp.value);
document.getElementById('lblJumlah').textContent=pcs?'Jumlah (pcs)':'Berat (kg)';inp.min=pcs?1:0.1;inp.step=pcs?1:0.1;
document.getElementById('total').textContent='Rp'+(b>0?Math.round(t*b).toLocaleString('id-ID'):0)};
document.getElementById('paket').onchange=f;document.getElementById('berat').oninput=f;f();
</script><?php endif; ?></div>
<?php
$rows = $pdo->query('SELECT t.*, p.nama, k.nama_paket, k.satuan FROM transaksi t JOIN pelanggan p USING(id_pelanggan) JOIN paket_layanan k USING(id_paket) ORDER BY id_transaksi DESC')->fetchAll(); ?>
<div class="card"><h2>Riwayat Transaksi</h2><div class="tw"><table><tr><th>No</th><th>Tanggal</th><th>Pelanggan</th><th>Paket</th><th>Berat/Jumlah</th><th>Total</th><th>Bayar</th><th>Status</th></tr>
<?php foreach ($rows as $r): ?><tr><td>#<?= $r['id_transaksi'] ?></td><td><?= $r['tanggal_masuk'] ?></td><td><?= e($r['nama']) ?></td><td><?= e($r['nama_paket']) ?></td><td><?= (float)$r['berat'] ?> <?= e($r['satuan']) ?></td><td><?= rp($r['total_biaya']) ?></td><td><?= e($r['metode_pembayaran']) ?></td><td><span class="badge"><?= $r['status_pengerjaan'] ?></span></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="8" class="mu">Belum ada transaksi</td></tr>'; ?></table></div></div>
<?php include 'footer.php';
