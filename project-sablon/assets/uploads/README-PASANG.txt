DISABLON STUDIO - TAMBAHAN 11 FOTO PRODUK

ISI FOLDER
- assets/uploads/: berisi 11 foto produk (6 kaos dan 5 jersey).
- database.sql: untuk instalasi database baru.
- tambahkan_produk.sql: untuk database lama yang sudah memiliki produk contoh Kaos Custom dan Jersey Custom.

CARA MEMASANG KE PROJECT YANG SUDAH ADA
1. Ekstrak ZIP ini.
2. Salin folder assets/uploads ke folder project-sablon/assets/.
   Pastikan hasil akhirnya project-sablon/assets/uploads/nama-foto.webp.
3. Buka phpMyAdmin, pilih database db_sablon, lalu menu SQL.
4. Buka file tambahkan_produk.sql, salin seluruh isinya, tempel di menu SQL, lalu klik Go/Jalankan.
5. Buka kembali website dan refresh dengan Ctrl + F5.

CATATAN PENTING
- index.php yang kamu kirim sudah memakai alamat gambar assets/uploads/nama-file, jadi bagian tag img tidak perlu diubah.
- Semua nama file gambar sudah disesuaikan dengan isi database.
- Jika project kamu memakai lokasi folder gambar yang berbeda, sesuaikan alamat pada tag img di index.php.
- Jangan import database.sql ke database lama jika tidak ingin mengulang proses database. Untuk database lama gunakan tambahkan_produk.sql.
