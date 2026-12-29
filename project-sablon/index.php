<?php
require_once __DIR__ . '/config/koneksi.php';
require_once __DIR__ . '/config/helper.php';

$cari = trim($_GET['q'] ?? '');
$kategori = trim($_GET['kategori'] ?? '');
$sql = "SELECT p.*, k.nama_kategori FROM produk p
        JOIN kategori k ON p.kategori_id = k.id
        WHERE 1=1";
$params = [];
if ($cari !== '') {
    $sql .= " AND (p.nama_produk LIKE :cari OR p.deskripsi LIKE :cari)";
    $params['cari'] = "%{$cari}%";
}
if ($kategori !== '') {
    $sql .= " AND k.nama_kategori = :kategori";
    $params['kategori'] = $kategori;
}
$sql .= " ORDER BY p.id DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$produk = $stmt->fetchAll();
$kategoriList = $pdo->query("SELECT nama_kategori FROM kategori ORDER BY nama_kategori")->fetchAll();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Disablon Studio | Sablon Custom</title>
    <link rel="stylesheet" href="assets/css/style.css?v=3">
</head>
<body>
<header class="site-header">
    <a class="brand" href="index.php"><span class="brand-mark">D</span><span>DISABLON<small>STUDIO</small></span></a>
    <nav class="nav">
        <a href="#beranda">Beranda</a>
        <a href="#produk">Produk</a>
        <a href="#harga">Harga</a>
        <a href="#kontak">Kontak</a>
        <?php if (!empty($_SESSION['user_id'])): ?>
            <a href="pages/dashboard.php">Dashboard</a>
            <a class="nav-login" href="auth/logout.php">Keluar</a>
        <?php else: ?>
            <a class="nav-login" href="auth/login.php">Login Admin</a>
        <?php endif; ?>
    </nav>
</header>

<main>
<section class="hero" id="beranda">
    <div class="hero-copy">
        <p class="eyebrow">CUSTOM APPAREL • PRINT • DESIGN</p>
        <h1>Ide kamu,<br><span>jadi kenyataan.</span></h1>
        <p class="hero-desc">Bikin jersey dan kaos custom dengan desain yang mencerminkan gaya dan identitasmu. Cocok untuk komunitas, tim, acara, maupun penggunaan sehari-hari.</p>
        <a class="btn btn-primary" href="#produk">Lihat Produk <span>↗</span></a>
    </div>
    <div class="hero-art">
        <div class="art-circle"></div>
        <div class="art-label">MAKE IT<br>YOUR STYLE</div>
        <div class="shirt-shape"><span>YOUR<br>DESIGN</span></div>
        <div class="art-sticker">PRINT<br>YOUR<br>STORY</div>
    </div>
    <div class="hero-bottom"><span>DISABLON STUDIO</span><span>DESIGN • PRINT • REPEAT</span></div>
</section>

<section class="products section" id="produk">
    <div class="section-heading">
        <div><p class="eyebrow">PILIH PRODUK FAVORITMU</p><h2>Produk <span>kami.</span></h2></div>
        <p>Dua pilihan apparel untuk kebutuhan dan karakter yang berbeda.</p>
    </div>
    <form class="filter-bar" method="GET" action="index.php#produk">
        <input type="search" name="q" placeholder="Cari produk..." value="<?= e($cari) ?>">
        <select name="kategori">
            <option value="">Semua kategori</option>
            <?php foreach ($kategoriList as $kat): ?>
                <option value="<?= e($kat['nama_kategori']) ?>" <?= $kategori === $kat['nama_kategori'] ? 'selected' : '' ?>><?= e($kat['nama_kategori']) ?></option>
            <?php endforeach; ?>
        </select>
        <button class="btn btn-dark" type="submit">Cari</button>
        <?php if ($cari !== '' || $kategori !== ''): ?><a class="reset-link" href="index.php#produk">Reset</a><?php endif; ?>
    </form>

    <div class="product-grid">
    <?php if (!$produk): ?>
        <p class="empty-state">Produk tidak ditemukan. Coba kata kunci lain.</p>
    <?php endif; ?>
    <?php foreach ($produk as $item): ?>
        <article class="product-card">
            <div class="product-image">
                <img src="assets/uploads/<?= e($item['gambar']) ?>" alt="<?= e($item['nama_produk']) ?>">
                <span class="product-tag"><?= e($item['nama_kategori']) ?></span>
            </div>
            <div class="product-info">
                <div><h3><?= e($item['nama_produk']) ?></h3><p><?= e($item['deskripsi']) ?></p></div>
                <div class="product-bottom">
                    <strong><?= rupiah($item['harga']) ?></strong>
                    <a href="https://wa.me/6281230144614?text=Halo%20Disablon%20Studio%2C%20saya%20tertarik%20dengan%20<?= urlencode($item['nama_produk']) ?>" target="_blank" rel="noopener">Pesan ↗</a>
                </div>
            </div>
        </article>
    <?php endforeach; ?>
    </div>
</section>

<!-- DAFTAR HARGA -->
<section id="harga" class="price-section">
    <div class="price-header">
        <span>02 / PRICE LIST</span>
        <h2>DAFTAR HARGA</h2>
        <p>"Sablon DTF Premium, Hasil Maksimal."</p>
    </div>

    <!-- LENGAN PENDEK -->
    <div class="price-box">
        <h3>Ukuran Sablon + Baju Lengan Pendek</h3>
        <div class="table-scroll">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Ukuran Baju</th>
                        <th>10x10 cm</th>
                        <th>15x15 cm</th>
                        <th>15x21 cm</th>
                        <th>20x25 cm</th>
                        <th>21x30 cm</th>
                        <th>25x35 cm</th>
                        <th>30x42 cm</th>
                        <th>33x50 cm</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>S - XL</td>
                        <td>Rp90.000</td>
                        <td>Rp95.000</td>
                        <td>Rp100.000</td>
                        <td>Rp105.000</td>
                        <td>Rp110.000</td>
                        <td>Rp115.000</td>
                        <td>Rp120.000</td>
                        <td>Rp130.000</td>
                    </tr>
                    <tr>
                        <td>XL++</td>
                        <td>Rp95.000</td>
                        <td>Rp100.000</td>
                        <td>Rp105.000</td>
                        <td>Rp110.000</td>
                        <td>Rp115.000</td>
                        <td>Rp120.000</td>
                        <td>Rp125.000</td>
                        <td>Rp135.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="price-note">Harga sudah termasuk Sablon + Baju</div>
    </div>

    <!-- LENGAN PANJANG -->
    <div class="price-box">
        <h3>Ukuran Sablon + Baju Lengan Panjang</h3>
        <div class="table-scroll">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Ukuran Baju</th>
                        <th>10x10 cm</th>
                        <th>15x15 cm</th>
                        <th>15x21 cm</th>
                        <th>20x25 cm</th>
                        <th>21x30 cm</th>
                        <th>25x35 cm</th>
                        <th>30x42 cm</th>
                        <th>33x50 cm</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>S - XL</td>
                        <td>Rp105.000</td>
                        <td>Rp110.000</td>
                        <td>Rp115.000</td>
                        <td>Rp120.000</td>
                        <td>Rp125.000</td>
                        <td>Rp130.000</td>
                        <td>Rp135.000</td>
                        <td>Rp145.000</td>
                    </tr>
                    <tr>
                        <td>XL++</td>
                        <td>Rp110.000</td>
                        <td>Rp115.000</td>
                        <td>Rp120.000</td>
                        <td>Rp125.000</td>
                        <td>Rp130.000</td>
                        <td>Rp135.000</td>
                        <td>Rp140.000</td>
                        <td>Rp150.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="price-note">Harga sudah termasuk Sablon + Baju</div>
    </div>

    <!-- BAJU ANAK -->
    <div class="price-box">
        <h3>Ukuran Sablon + Baju Anak-anak</h3>
        <div class="table-scroll">
            <table class="price-table">
                <thead>
                    <tr>
                        <th>Ukuran Baju</th>
                        <th>10x10 cm</th>
                        <th>15x15 cm</th>
                        <th>15x21 cm</th>
                        <th>20x25 cm</th>
                        <th>21x30 cm</th>
                        <th>25x35 cm</th>
                        <th>30x42 cm</th>
                        <th>33x50 cm</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>S - XL</td>
                        <td>Rp79.000</td>
                        <td>Rp84.000</td>
                        <td>Rp89.000</td>
                        <td>Rp104.000</td>
                        <td>Rp109.000</td>
                        <td>Rp114.000</td>
                        <td>Rp119.000</td>
                        <td>Rp129.000</td>
                    </tr>
                    <tr>
                        <td>XL++</td>
                        <td>Rp84.000</td>
                        <td>Rp89.000</td>
                        <td>Rp104.000</td>
                        <td>Rp109.000</td>
                        <td>Rp114.000</td>
                        <td>Rp119.000</td>
                        <td>Rp124.000</td>
                        <td>Rp134.000</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="price-note">Harga sudah termasuk Sablon + Baju</div>
    </div>
</section>

<section class="contact-section" id="kontak">
    <div class="contact-heading">
        <span>03 / CONTACT</span>
        <h2>Hubungi Kami.</h2>
        <p>Punya ide desain? Mari wujudkan bersama Disablon Studio.</p>
    </div>

    <div class="contact-grid">
        <h3>Media Sosial</h3>

        <a class="social-link" href="https://wa.me/6281230144614" target="_blank" rel="noopener">
            <span class="social-icon">☎</span>
            <span>
                <strong>WhatsApp</strong>
                <small>0812 3014 4614</small>
            </span>
        </a>

        <a class="social-link" href="https://www.instagram.com/disablonstudio_/" target="_blank" rel="noopener">
            <span class="social-icon">◎</span>
            <span>
                <strong>Instagram</strong>
                <small>@disablonstudio_</small>
            </span>
        </a>

        <a class="social-link" href="https://www.tiktok.com/@disablon.studio" target="_blank" rel="noopener">
            <span class="social-icon">♪</span>
            <span>
                <strong>TikTok</strong>
                <small>@disablon.studio</small>
            </span>
        </a>

        <a class="social-link" href="https://www.facebook.com/" target="_blank" rel="noopener">
            <span class="social-icon">f</span>
            <span>
                <strong>Facebook</strong>
                <small>DiSablonstudio klr</small>
            </span>
        </a>
    </div>
</section>
</main>

<footer class="footer">
    <a class="brand" href="index.php"><span class="brand-mark">D</span><span>DISABLON<small>STUDIO</small></span></a>
    <p>© <?= date('Y') ?> Disablon Studio. All rights reserved.</p>
    <a href="#beranda">Kembali ke atas ↑</a>
</footer>
</body>
</html>