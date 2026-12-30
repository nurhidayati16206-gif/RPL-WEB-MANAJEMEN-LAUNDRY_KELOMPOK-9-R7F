<?php
require 'koneksi.php'; wajib(['Kasir']);
$q = 'SELECT t.*, p.nama, p.no_hp, k.nama_paket, k.tarif_per_kg, k.satuan FROM transaksi t JOIN pelanggan p USING(id_pelanggan) JOIN paket_layanan k USING(id_paket)';
$t = null;
if (isset($_GET['id'])) {
    $s = $pdo->prepare("$q WHERE t.id_transaksi=?"); $s->execute([(int)$_GET['id']]); $t = $s->fetch();
    if ($t) { // satu transaksi maksimal satu nota
        $n = $pdo->prepare('SELECT id_nota FROM nota WHERE id_transaksi=?'); $n->execute([$t['id_transaksi']]); $idn = $n->fetchColumn();
        if (!$idn) { $pdo->prepare('INSERT INTO nota (tanggal_cetak,id_transaksi) VALUES (CURDATE(),?)')->execute([$t['id_transaksi']]); $idn = $pdo->lastInsertId(); }
    }
}
$rows = $pdo->query("$q ORDER BY id_transaksi DESC")->fetchAll();
$judul = 'Nota'; include 'header.php'; ?>
<div class="card noprint"><h2>Pilih Transaksi untuk Nota</h2><div class="tw"><table><tr><th>No</th><th>Pelanggan</th><th>Total</th><th>Status</th><th></th></tr>
<?php foreach ($rows as $r): ?><tr><td>#<?= $r['id_transaksi'] ?></td><td><?= e($r['nama']) ?></td><td><?= rp($r['total_biaya']) ?></td><td><span class="badge"><?= $r['status_pengerjaan'] ?></span></td>
<td><a class="btn" href="?id=<?= $r['id_transaksi'] ?>">Buat Nota</a></td></tr>
<?php endforeach; if (!$rows) echo '<tr><td colspan="5" class="mu">Belum ada transaksi</td></tr>'; ?></table></div></div>
<?php if ($t):
  $hp = preg_replace('/\D/', '', $t['no_hp']); if ($hp[0] === '0') $hp = '62' . substr($hp, 1);
  $pesan = "*FAKTUR TRANSAKSI*\n"
    . "Jl. Raya Tengah No.5A Jakarta Timur\n"
    . "TIGA NONA CLEAN\n"
    . "Pelanggan  : {$t['nama']}\n"
    . "======================\n"
    . "Detail pesanan:\n"
    . "Layanan:\n"
    . "Paket {$t['nama_paket']} " . (float)$t['berat'] . " {$t['satuan']}\n"
    . "==============\n"
    . "Total tagihan : " . rp($t['total_biaya']) . "\n"
    . "Pembayaran:{$t['metode_pembayaran']}\n"
    . "=================\n"
    . "Terima kasih Telah Berlangganan dengan Tiganona_Clean"; ?>
<div class="card"><h2 class="noprint">Preview Nota</h2>
<div class="nota"><b>LAUNDRY KILOAN</b><br>Nota #<?= $idn ?> · <?= date('Y-m-d') ?><hr>
<div>Pelanggan: <?= e($t['nama']) ?></div><div>HP: <?= e($t['no_hp']) ?></div><hr>
<div class="r"><span><?= e($t['nama_paket']) ?></span><span><?= rp($t['tarif_per_kg']) ?>/<?= e($t['satuan']) ?></span></div>
<div class="r"><span><?= $t['satuan'] === 'pcs' ? 'Jumlah' : 'Berat' ?></span><span><?= (float)$t['berat'] ?> <?= e($t['satuan']) ?></span></div><hr>
<div class="r"><b>TOTAL</b><b><?= rp($t['total_biaya']) ?></b></div>
<div class="r"><span>Bayar</span><span><?= e($t['metode_pembayaran']) ?></span></div>
<div class="r"><span>Status</span><span><?= $t['status_pengerjaan'] ?></span></div><hr><center>Terima kasih</center></div>
<p class="noprint" style="text-align:center"><button onclick="window.print()">Cetak</button>
<button class="sec" onclick="window.print()">Simpan PDF</button>
<a class="btn sec" target="_blank" href="https://wa.me/<?= $hp ?>?text=<?= rawurlencode($pesan) ?>">Kirim WhatsApp</a></p>
<p class="mu noprint" style="text-align:center">Simpan PDF: pilih “Save as PDF” pada dialog cetak. WhatsApp memakai Click to Chat (dibuka manual).</p></div>
<?php endif; include 'footer.php';