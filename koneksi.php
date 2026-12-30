<?php
// Konfigurasi koneksi database (default XAMPP: user root, tanpa password)
session_start();
$pdo = new PDO('mysql:host=127.0.0.1;dbname=db_laundry;charset=utf8mb4', 'root', '', [
    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
]);
const STATUS = ['Diterima', 'Dicuci', 'Disetrika', 'Selesai'];
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function rp($n) { return 'Rp' . number_format((float)$n, 0, ',', '.'); }
function redirect($u) { header("Location: $u"); exit; }
function flash($m, $ok = true) { $_SESSION['flash'] = [$m, $ok]; }
// Wajib login; $roles = daftar peran yang boleh mengakses (kosong = semua peran)
function wajib($roles = []) {
    if (empty($_SESSION['u'])) redirect('login.php');
    if ($roles && !in_array($_SESSION['u']['peran'], $roles)) { http_response_code(403); exit('Akses ditolak.'); }
}
