<?php
$peran = $_SESSION['u']['peran'];
$menu = [
  'Kasir' => ['pelanggan.php' => 'Data Pelanggan', 'transaksi.php' => 'Transaksi', 'nota.php' => 'Nota'],
  'Staf Operasional' => ['status.php' => 'Status Pengerjaan'],
  'Pemilik' => ['index.php' => 'Ringkasan', 'paket.php' => 'Paket/Tarif', 'status.php' => 'Lihat Status'],
][$peran];
$hal = basename($_SERVER['SCRIPT_NAME']);
?>
<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($judul) ?> - Manajemen Laundry</title><link rel="stylesheet" href="style.css"></head><body>
<header class="noprint"><b>🧺 tiganona_clean</b>
<span><?= e($_SESSION['u']['username']) ?> · <?= e($peran) ?> <a class="btn sec" href="logout.php">Logout</a></span></header>
<nav class="noprint"><?php foreach ($menu as $f => $n): ?><a class="<?= $f === $hal ? 'on' : '' ?>" href="<?= $f ?>"><?= $n ?></a><?php endforeach; ?></nav>
<main>
<?php if (!empty($_SESSION['flash'])): [$m, $ok] = $_SESSION['flash']; unset($_SESSION['flash']); ?>
<div class="flash <?= $ok ? 'ok' : 'er' ?> noprint"><?= e($m) ?></div><?php endif; ?>
