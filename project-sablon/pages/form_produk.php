<?php
// Form bersama untuk tambah dan edit produk.
$kategoriList = $pdo->query("SELECT * FROM kategori ORDER BY nama_kategori")->fetchAll();
?>
<label>Nama produk<input name="nama_produk" required maxlength="120" value="<?= e($data['nama_produk'] ?? '') ?>"></label>
<label>Kategori<select name="kategori_id" required><?php foreach($kategoriList as $k): ?><option value="<?= (int)$k['id'] ?>" <?= (isset($data['kategori_id']) && (int)$data['kategori_id']===(int)$k['id'])?'selected':'' ?>><?= e($k['nama_kategori']) ?></option><?php endforeach; ?></select></label>
<label>Harga (Rupiah)<input type="number" name="harga" min="0" required value="<?= e($data['harga'] ?? '') ?>"></label>
<label>Deskripsi<textarea name="deskripsi" rows="4" required><?= e($data['deskripsi'] ?? '') ?></textarea></label>
<label>Foto produk <span class="muted">(JPG, PNG, WEBP maksimal 2 MB)</span><input type="file" name="gambar" accept=".jpg,.jpeg,.png,.webp"></label>
