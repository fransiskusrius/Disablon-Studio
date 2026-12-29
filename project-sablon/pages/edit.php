<?php
require_once __DIR__ . '/../config/koneksi.php'; require_once __DIR__ . '/../config/helper.php'; wajib_login();
$id=(int)($_GET['id']??0); $stmt=$pdo->prepare("SELECT * FROM produk WHERE id=?"); $stmt->execute([$id]); $data=$stmt->fetch();
if(!$data){http_response_code(404);exit('Produk tidak ditemukan.');}
$pesan='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    $nama=trim($_POST['nama_produk']??''); $kategori=(int)($_POST['kategori_id']??0); $harga=(int)($_POST['harga']??0); $deskripsi=trim($_POST['deskripsi']??''); $gambar=$data['gambar'];
    if(isset($_FILES['gambar']) && $_FILES['gambar']['error']!==UPLOAD_ERR_NO_FILE && $_FILES['gambar']['error']===UPLOAD_ERR_OK){
        $f=$_FILES['gambar']; $allowed=['image/jpeg'=>'jpg','image/png'=>'png','image/webp'=>'webp']; $mime=(new finfo(FILEINFO_MIME_TYPE))->file($f['tmp_name']);
        if($f['size']>2*1024*1024 || !isset($allowed[$mime])) $pesan='File harus JPG, PNG, atau WEBP maksimal 2 MB.';
        else { $baru=bin2hex(random_bytes(12)).'.'.$allowed[$mime]; if(move_uploaded_file($f['tmp_name'],__DIR__.'/../assets/uploads/'.$baru)){ if($gambar!=='') @unlink(__DIR__.'/../assets/uploads/'.$gambar); $gambar=$baru; } }
    }
    if(!$pesan && $nama!=='' && $deskripsi!=='' && $harga>=0){
        $up=$pdo->prepare("UPDATE produk SET kategori_id=?,nama_produk=?,deskripsi=?,harga=?,gambar=? WHERE id=?"); $up->execute([$kategori,$nama,$deskripsi,$harga,$gambar,$id]); header('Location: dashboard.php'); exit;
    } elseif(!$pesan) $pesan='Periksa kembali data produk.';
}
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Edit Produk</title><link rel="stylesheet" href="../assets/css/style.css"></head><body class="admin-page"><main class="form-wrap"><a class="back-link" href="dashboard.php">← Kembali</a><p class="eyebrow">KATALOG</p><h1>Edit produk</h1><?php if($pesan): ?><p class="alert"><?= e($pesan) ?></p><?php endif; ?><form class="product-form" method="POST" enctype="multipart/form-data"><?php include 'form_produk.php'; ?><img class="edit-preview" src="../assets/uploads/<?= e($data['gambar']) ?>" alt="Foto saat ini"><button class="btn btn-primary" type="submit">Simpan perubahan</button></form></main></body></html>
