<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
$pesan = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nama = trim($_POST['nama'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($nama === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($password) < 8) {
        $pesan = 'Lengkapi data dengan benar. Password minimal 8 karakter.';
    } else {
        $cek = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $cek->execute([$email]);
        if ($cek->fetch()) {
            $pesan = 'Email sudah terdaftar.';
        } else {
            $stmt = $pdo->prepare("INSERT INTO users (nama, email, password) VALUES (?, ?, ?)");
            $stmt->execute([$nama, $email, password_hash($password, PASSWORD_DEFAULT)]);
            header('Location: login.php?daftar=berhasil'); exit;
        }
    }
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Daftar Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="auth-page"><form class="auth-card" method="POST"><a class="brand" href="../index.php"><span class="brand-mark">D</span><span>DISABLON<small>STUDIO</small></span></a><p class="eyebrow">BUAT AKUN</p><h1>Daftar admin</h1><?php if($pesan): ?><p class="alert"><?= e($pesan) ?></p><?php endif; ?><label>Nama<input name="nama" required></label><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" minlength="8" required></label><button class="btn btn-primary full" type="submit">Buat akun</button><p class="auth-foot">Sudah punya akun? <a href="login.php">Login</a></p></form></body></html>
