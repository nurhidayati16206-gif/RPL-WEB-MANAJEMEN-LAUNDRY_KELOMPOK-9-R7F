<?php
require 'koneksi.php';

/**
 * Tentukan halaman tujuan setelah login berdasarkan peran pengguna.
 */
function halamanTujuan(string $peran): string
{
    return match ($peran) {
        'Kasir'            => 'transaksi.php',
        'Staf Operasional' => 'status.php',
        default            => 'index.php',
    };
}

$err = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $err = 'Username dan password wajib diisi.';
    } else {
        $stmt = $pdo->prepare('SELECT * FROM pengguna WHERE username = ?');
        $stmt->execute([$username]);
        $row = $stmt->fetch();

        $ok = false;

        if ($row) {
            if (password_verify($password, $row['password'])) {
                $ok = true;
            } elseif (hash_equals($row['password'], $password)) {
                // Password demo masih teks biasa: upgrade ke hash
                $ok = true;
                $pdo->prepare('UPDATE pengguna SET password = ? WHERE id_pengguna = ?')
                    ->execute([password_hash($password, PASSWORD_DEFAULT), $row['id_pengguna']]);
            }
        }

        if ($ok) {
            session_regenerate_id(true);
            $_SESSION['u'] = [
                'id'       => $row['id_pengguna'],
                'username' => $row['username'],
                'peran'    => $row['peran'],
            ];
            redirect(halamanTujuan($row['peran']));
        }

        $err = 'Login gagal: username atau password salah.';
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login - Manajemen Laundry</title>
    <link rel="stylesheet" href="style.css">
    <style>
        /* logo + judul sejajar */
        .card.login .brand {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            margin-bottom: 4px;
        }

        .card.login .logo {
            width: 70px;
            height: 45px;
            object-fit: cover;
            object-position: center;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(15, 23, 42, 0.15);
            flex-shrink: 0;
        }

        .card.login .judul {
            margin: 0;
            letter-spacing: 0.08em;
            text-align: left;
        }

        .card.login .alamat {
            text-align: center;
            margin: 0 0 20px;
            font-size: 13px;
            line-height: 1.5;
            color: #64748b;
        }

        .card.login .tagline {
            display: flex;
            align-items: center;
            justify-content: center;
            text-align: center;
            width: 100%;
            gap: 12px;
            margin: 22px 0 0;
            font-size: 13px;
            letter-spacing: 0.12em;
            text-transform: lowercase;
            font-style: italic;
            color: #94a3b8;
        }

        /* garis tipis di kiri dan kanan teks */
        .card.login .tagline::before,
        .card.login .tagline::after {
            content: "";
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, #cbd5e1, transparent);
        }

        /* teks dengan warna gradasi */
        .card.login .tagline span {
            flex: 0 0 auto;
            background: linear-gradient(90deg, #38bdf8, #6366f1);
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <form class="card login" method="post">
        <div class="brand">
            <img class="logo" src="ikonlaundry.jpg" alt="Logo Tiga Nona Clean">
            <h2 class="judul">TIGA NONA CLEAN</h2>
        </div>
        <p class="alamat">Jl. Raya Tengah No.5A Jakarta Timur</p>

        <?php if ($err): ?>
            <div class="flash er"><?= e($err) ?></div>
        <?php endif; ?>

        <p>
            <label>Username</label>
            <input name="username" autofocus>
        </p>
        <p>
            <label>Password</label>
            <input name="password" type="password">
        </p>

        <button style="width:100%">Login</button>
        <p class="tagline"><span>KEPUASAN PELANGGAN, PRIORITAS KAMI</span></p>
    </form>
</body>
</html>