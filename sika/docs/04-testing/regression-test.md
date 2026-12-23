# Regression Test Matrix

Lingkungan uji: PHP 8.3, MariaDB 10.11, database sika_mvc, akun sika_app.

| ID | Skenario | Expected | Actual | Status |
|---|---|---|---|---|
| REG-01 | READ daftar | Data tampil + prodi | HTTP 200, prodi tampil | PASS |
| REG-02 | CREATE valid | Tersimpan sekali | 302, 1 baris | PASS |
| REG-03 | CREATE email invalid | Ditolak server | Pesan error, tidak tersimpan | PASS |
| REG-04 | CREATE duplikat | Pesan terkontrol | "NIM atau email sudah digunakan" | PASS |
| REG-05 | EDIT NIM valid | Form terisi | HTTP 200, form terisi | PASS |
| REG-06 | EDIT NIM tidak ada | 404 | HTTP 404 | PASS |
| REG-07 | UPDATE valid | Tersimpan | 302, data berubah | PASS |
| REG-08 | DELETE via POST | Terhapus sesuai relasi | Mahasiswa dan KRS terhapus | PASS |
| REG-09 | DELETE via GET | 405 | HTTP 405, data tetap | PASS |
| REG-10 | Input markup HTML | Tampil sebagai teks | Ter-encode | PASS |
| REG-11 | Action acak | 404 | HTTP 404 | PASS |
| REG-12 | Review credential | Tidak ada secret nyata | config.php di-ignore | PASS |

Tidak ada defect pada pengujian akhir.
