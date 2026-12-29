<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
$pesan = isset($_GET['daftar']) ? 'Pendaftaran berhasil. Silakan login.' : '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();
    if ($user && password_verify($password, $user['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['nama'] = $user['nama'];
        header('Location: ../pages/dashboard.php'); exit;
    }
    $pesan = 'Email atau password salah.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Login Admin</title><link rel="stylesheet" href="../assets/css/style.css"></head>
<body class="auth-page"><form class="auth-card" method="POST"><a class="brand" href="../index.php"><span class="brand-mark">D</span><span>DISABLON<small>STUDIO</small></span></a><p class="eyebrow">AREA ADMIN</p><h1>Selamat datang.</h1><?php if($pesan): ?><p class="alert"><?= e($pesan) ?></p><?php endif; ?><label>Email<input type="email" name="email" required></label><label>Password<input type="password" name="password" required></label><button class="btn btn-primary full" type="submit">Login</button><p class="auth-foot">Belum punya akun? <a href="register.php">Daftar</a></p><a class="back-link" href="../index.php">← Kembali ke website</a></form></body></html>
