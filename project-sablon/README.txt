DISABLON STUDIO - WEBSITE SABLON CUSTOM

FITUR
- Tampilan website responsif menggunakan HTML5 semantik dan CSS native (Flexbox/Grid).
- Katalog hanya menampilkan dua produk awal: Jersey dan Kaos.
- Pencarian produk dan filter kategori menggunakan SQL LIKE.
- Register, login, logout dengan PHP Session.
- Password disimpan menggunakan password_hash() dan diverifikasi password_verify().
- CRUD produk (tambah, lihat, edit, hapus).
- Upload gambar JPG, PNG, WEBP maksimal 2 MB.
- Prepared Statements (PDO) dan htmlspecialchars untuk keamanan dasar.

CARA MENJALANKAN (XAMPP)
1. Ekstrak folder project-sablon ke dalam C:\xampp\htdocs\
2. Jalankan Apache dan MySQL dari XAMPP.
3. Buka http://localhost/phpmyadmin
4. Import file database.sql.
5. Sesuaikan username/password database di config/koneksi.php jika berbeda.
6. Buka http://localhost/project-sablon/
7. Untuk mengelola katalog, pilih Login Admin lalu Daftar untuk membuat akun pertama.
8. Login dan buka Dashboard untuk tambah/edit/hapus produk.

CATATAN
- Nomor WhatsApp pada tombol Pesan di index.php masih contoh 6280000000000.
  Ganti dengan nomor WhatsApp usaha dalam format kode negara tanpa tanda +.
- Gambar kaos menggunakan salah satu foto contoh yang diberikan.
- Gambar jersey berupa ilustrasi mockup SVG lokal agar website tetap memiliki tepat dua foto produk.
- Untuk produksi, tambahkan proteksi CSRF, pembatasan percobaan login, dan konfigurasi server HTTPS.
