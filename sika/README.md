# SIKA - OOP + MVC (Bab 7)

## Menjalankan (Windows + XAMPP)
1. Nyalakan MySQL di XAMPP.
2. Import `database/sika.sql` lewat phpMyAdmin (tab Import). Database baru: `sika_mvc`.
3. `config/config.php` sudah diisi default XAMPP (root, tanpa password). Sesuaikan bila berbeda.
   Jika file ini tidak ada (hasil clone), salin dari `config.example.php`.
4. Di folder `sika`: `php -S localhost:8000 -t public`
   (bila `php` tidak dikenali: `C:\xampp\php\php.exe -S localhost:8000 -t public`)
5. Buka http://localhost:8000

## Uji OOP
Buka http://localhost:8000/oop-test.php (2 Mahasiswa, 2 Dosen).

## Route
`?action=` dashboard, index, create, edit, delete (POST saja). Selain itu 404.

## Struktur
app/ (Core, Entities, Controllers, Models, Views), config/, public/, database/, docs/

## Keterbatasan
Belum ada login, otorisasi, dan token CSRF.
