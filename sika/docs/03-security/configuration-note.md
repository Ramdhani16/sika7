# Configuration Note

1. Salin config/config.example.php menjadi config/config.php.
2. Isi host, nama database, user, dan password lokal.
3. config.php ada di .gitignore dan berada di luar public/. Periksa git status sebelum commit.
4. Akun least privilege: ganti password di database/user_app.example.sql, jalankan sebagai root, lalu pakai sika_app di config.php.
5. Jalankan server dengan document root public/.
