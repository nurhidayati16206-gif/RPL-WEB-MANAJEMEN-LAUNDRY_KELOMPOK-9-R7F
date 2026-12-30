<?php
require 'koneksi.php'; wajib();
if ($_SESSION['u']['peran'] === 'Kasir') redirect('transaksi.php');
if ($_SESSION['u']['peran'] === 'Staf Operasional') redirect('status.php');
$judul = 'Ringkasan';
$total = $pdo->query('SELECT COUNT(*) FROM transaksi')->fetchColumn();
$selesai = $pdo->query("SELECT COUNT(*) FROM transaksi WHERE status_pengerjaan='Selesai'")->fetchColumn();
$omzet = $pdo->query('SELECT COALESCE(SUM(total_biaya),0) FROM transaksi')->fetchColumn();
include 'header.php'; ?>
<div class="card"><h2>Ringkasan Pengelolaan</h2><div class="g">
<div><div class="mu">Total transaksi</div><div class="tot"><?= $total ?></div></div>
<div><div class="mu">Dalam proses</div><div class="tot"><?= $total - $selesai ?></div></div>
<div><div class="mu">Selesai</div><div class="tot"><?= $selesai ?></div></div>
<div><div class="mu">Total pendapatan</div><div class="tot"><?= rp($omzet) ?></div></div></div></div>
<?php include 'footer.php';
