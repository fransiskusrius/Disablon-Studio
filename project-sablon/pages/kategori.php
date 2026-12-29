<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';

// Cek apakah user sudah login
if (empty($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

$pesan = '';
$error = '';$editData = null;

// --- CREATE & UPDATE ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {$nama = trim($_POST['nama_kategori'] ?? '');$id   = isset($_POST['id']) ? (int)$_POST['id'] : 0;

    if ($nama === '') {$error = 'Nama kategori wajib diisi.';
    } else {
        try {
            if ($id > 0) {
                // Update kategori
                $stmt =$pdo->prepare("UPDATE kategori SET nama_kategori = :nama WHERE id = :id");
                $stmt->execute(['nama' =>$nama, 'id' => $id]);$pesan = 'Kategori berhasil diperbarui.';
            } else {
                // Tambah kategori baru
                $stmt =$pdo->prepare("INSERT INTO kategori (nama_kategori) VALUES (:nama)");
                $stmt->execute(['nama' => $nama]);$pesan = 'Kategori baru berhasil ditambahkan.';
            }
        } catch (PDOException $e) {$error = 'Gagal menyimpan kategori (mungkin nama kategori sudah ada).';
        }
    }
}

// --- DELETE ---
if (isset($_GET['hapus'])) {
    $hapusId = (int)$_GET['hapus'];
    try {
        $stmt =$pdo->prepare("DELETE FROM kategori WHERE id = :id");
        $stmt->execute(['id' => $hapusId]);$pesan = 'Kategori berhasil dihapus.';
    } catch (PDOException $e) {$error = 'Kategori tidak bisa dihapus karena masih digunakan oleh produk.';
    }
}

// --- AMBIL DATA UNTUK FORM EDIT ---
if (isset($_GET['edit'])) {
    $editId = (int)$_GET['edit'];
    $stmt =$pdo->prepare("SELECT * FROM kategori WHERE id = :id");
    $stmt->execute(['id' =>$editId]);
    $editData =$stmt->fetch();
}

// --- READ (Ambil semua kategori beserta jumlah produknya) ---
$kategoriList =$pdo->query("
    SELECT k.id, k.nama_kategori, COUNT(p.id) AS total_produk
    FROM kategori k
    LEFT JOIN produk p ON p.kategori_id = k.id
    GROUP BY k.id, k.nama_kategori
    ORDER BY k.id DESC
")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori | Disablon Studio</title>
    <link rel="stylesheet" href="../assets/css/style.css?v=3">
</head>
<body>
<header class="site-header">
    <a class="brand" href="../index.php"><span class="brand-mark">D</span><span>DISABLON<small>STUDIO</small></span></a>
    <nav class="nav">
        <a href="dashboard.php">Dashboard Produk</a>
        <a href="kategori.php">Kelola Kategori</a>
        <a class="nav-login" href="../auth/logout.php">Keluar</a>
    </nav>
</header>

<main class="section">
    <div class="section-heading">
        <div>
            <p class="eyebrow">MANAJEMEN DATA</p>
            <h2>Kelola <span>Kategori.</span></h2>
        </div>
        <p>Tambah, ubah, atau hapus kategori produk sablon.</p>
    </div>

    <?php if ($pesan): ?>
        <p style="color: green; margin-bottom: 1rem; font-weight: bold;"><?= e($pesan) ?></p>
    <?php endif; ?>
    <?php if ($error): ?>
        <p style="color: red; margin-bottom: 1rem; font-weight: bold;"><?= e($error) ?></p>
    <?php endif; ?>

    <!-- Form Tambah / Edit Kategori -->
    <form method="POST" action="kategori.php" class="filter-bar" style="margin-bottom: 2rem;">
        <?php if ($editData): ?>
            <input type="hidden" name="id" value="<?= (int)$editData['id'] ?>">
        <?php endif; ?>
        <input type="text" name="nama_kategori" placeholder="Nama kategori (mis. Hoodie)" required
               value="<?= e($editData['nama_kategori'] ?? '') ?>">
        <button class="btn btn-dark" type="submit">
            <?= $editData ? 'Simpan Perubahan'