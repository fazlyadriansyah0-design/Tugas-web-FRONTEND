PANDUAN MENJALANKAN APLIKASI LOGIN

1. Ekstrak folder perbaikan_login ke:
   C:\xampp\htdocs\

2. Pastikan hasil akhirnya:
   C:\xampp\htdocs\perbaikan_login\index.html
   C:\xampp\htdocs\perbaikan_login\register.html
   C:\xampp\htdocs\perbaikan_login\home.html
   dan file PHP lainnya berada dalam folder yang sama.

3. Buka XAMPP Control Panel, lalu Start Apache dan MySQL.

4. Buka phpMyAdmin:
   http://localhost/phpmyadmin

5. Pilih tab Import, pilih file db_tugas.sql, lalu klik Import/Go.
   File SQL membuat database db_tugas dan tabel users.

6. Buka aplikasi melalui:
   http://localhost/perbaikan_login/index.html

   JANGAN membuka index.html dengan file:// atau Live Server VS Code,
   karena Live Server tidak menjalankan PHP.

7. Registrasi akun baru, kemudian login menggunakan akun tersebut.

Catatan:
- Akun uji admin / 12345 disediakan oleh SQL.
- Password akun baru disimpan dengan password_hash().
- Akun lama yang password-nya masih berupa teks biasa tetap dapat login;
  setelah login berhasil password akan otomatis diubah menjadi hash.
- Pada halaman Home, kolom password dikosongkan. Isi hanya jika ingin
  mengganti password. Password tidak dikirim kembali ke browser.
- Jika nama database atau user MySQL berbeda, sesuaikan koneksi.php.
