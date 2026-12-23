# Keputusan Arsitektur: MVC manual

- Konteks: CRUD procedural mencampur koneksi, SQL, validasi, dan HTML.
- Keputusan: MVC manual tanpa framework, satu front controller, dependency lewat constructor.
- Alasan: tanggung jawab jelas dan mudah diuji, sesuai tujuan praktikum.
- Entities dipakai untuk latihan OOP (oop-test.php); CRUD masih bertukar data dalam bentuk array.
- Batas: belum ada autentikasi, otorisasi, dan token CSRF (rencana Bab 8).
