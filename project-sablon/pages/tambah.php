<?php
require_once __DIR__ . '/../config/koneksi.php'; require_once __DIR__ . '/../config/helper.php'; wajib_login();
$pesan='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nama=trim($_POST['nama_produk']??''); $kategori=(int)($_POST['kategori_id']??0); $harga=(int)($_POST['harga']??0); $deskripsi=trim($_POST['deskripsi']??'');
    $gambar=''; 
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error']===UPLOAD_ERR_OK){
        $f=$_FILES['gambar']; $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp']; $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if($f['size']>2*1024*1024 || !isset($allowed[$mime])) $pesan='File harus berupa JPG, PNG, atau WEBP dan maksimal 2 MB.';
        else { $gambar=bin2hex(random_bytes(12)).'.'.$allowed[$mime]; move_uploaded_file($f['tmp_name'],__DIR__.'/../assets/uploads/'.$gambar); }
    } else $pesan='Foto produk wajib diunggah.';
    if(!$pesan && $nama!=='' && $deskripsi!=='' && $harga>=0){
        $stmt=$pdo->prepare("INSERT INTO produk (kategori_id,nama_produk,deskripsi,harga,gambar) VALUES (?,?,?,?,?)");
        $stmt->execute([$kategori,$nama,$deskripsi,$harga,$gambar]); header('Location: dashboard.php'); exit;
    } elseif(!$pesan) $pesan='Periksa kembali data produk.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Tambah Produk</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-page"><main class="form-wrap"><a class="back-link" href="dashboard.php">← Kembali</a><p class="eyebrow">KATALOG</p><h1>Tambah produk</h1><?php if($pesan): ?><p class="alert"><?= e($pesan) ?></p><?php endif; ?><form class="product-form" method="POST" enctype="multipart/form-data"><?php $data=[]; include 'form_produk.php'; ?><button class="btn btn-primary" type="submit">Simpan produk</button></form></main></body></html>
