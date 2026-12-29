<?php
require_once __DIR__ . '/../config/koneksi.php'; require_once __DIR__ . '/../config/helper.php'; wajib_login();
if($_SERVER['REQUEST_METHOD']!=='POST'){header('Location: dashboard.php');exit;}
$id=(int)($_POST['id']??0);
$stmt=$pdo->prepare("SELECT gambar FROM produk WHERE id=?");$stmt->execute([$id]);$item=$stmt->fetch();
if($item){$del=$pdo->prepare("DELETE FROM produk WHERE id=?");$del->execute([$id]);if($item['gambar']!==''){@unlink(__DIR__.'/../assets/uploads/'.$item['gambar']);}}
header('Location: dashboard.php');exit;
