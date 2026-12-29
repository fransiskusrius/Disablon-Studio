<?php
require_once __DIR__ . '/../config/koneksi.php';
require_once __DIR__ . '/../config/helper.php';
wajib_login();
$produk = $pdo->query("SELECT p.*, k.nama_kategori FROM produk p JOIN kategori k ON p.kategori_id=k.id ORDER BY p.id DESC")->fetchAll();
?>
<a href="kategori.php">Kelola Kategori</a>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Dashboard | Disablon Studio</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-page">
<header class="admin-top"><a class="brand" href="../index.php"><span class="brand-mark">D</span><span>DISABLON<small>STUDIO</small></span></a><div>Halo, <?= e($_SESSION['nama']) ?> · <a href="../auth/logout.php">Logout</a></div></header>
<main class="admin-wrap"><div class="admin-heading"><div><p class="eyebrow">PANEL PENGELOLAAN</p><h1>Daftar produk</h1><p>Kelola produk jersey dan kaos yang tampil di halaman utama.</p></div><a class="btn btn-primary" href="tambah.php">+ Tambah produk</a></div>
<div class="admin-table-wrap"><table><thead><tr><th>Foto</th><th>Nama produk</th><th>Kategori</th><th>Harga</th><th>Aksi</th></tr></thead><tbody>
<?php foreach($produk as $p): ?><tr><td><img class="table-thumb" src="../assets/uploads/<?= e($p['gambar']) ?>" alt=""></td><td><?= e($p['nama_produk']) ?></td><td><?= e($p['nama_kategori']) ?></td><td><?= rupiah($p['harga']) ?></td><td class="actions"><a href="edit.php?id=<?= (int)$p['id'] ?>">Edit</a><form method="POST" action="hapus.php" onsubmit="return confirm('Yakin ingin menghapus produk ini?')"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>"><button type="submit">Hapus</button></form></td></tr><?php endforeach; ?>
<?php if(!$produk): ?><tr><td colspan="5">Belum ada produk.</td></tr><?php endif; ?>
</tbody></table></div><a class="back-link" href="../index.php">← Lihat website</a></main></body></html>
