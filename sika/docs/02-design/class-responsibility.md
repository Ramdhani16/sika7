# Class Responsibility Matrix

| Class/Modul | Tanggung jawab | Data yang diketahui | Operasi publik | Tidak boleh |
|---|---|---|---|---|
| Database | Membuat koneksi PDO | Konfigurasi DB | pdo() | Merender HTML, mengatur route |
| MahasiswaModel | Query data mahasiswa | Tabel mahasiswa, prodi | all, find, create, update, delete | Membaca $_POST, menulis HTML |
| ProdiModel | Query program studi | Tabel prodi | all, exists | Membaca request |
| DashboardModel | Rekap data | Tabel akademik | totals, perProdi, terbaru | Merender HTML |
| MahasiswaController | Request, validasi, redirect | Aturan input | index, create, edit, delete | Menulis SQL |
| DashboardController | Menyiapkan data dashboard | - | index | Menulis SQL |
| View | Menampilkan HTML ter-encode | Data dari Controller | - | Query database |
| Router (public/index.php) | Allow-list action | Daftar action | - | Business logic |
| CivitasAkademika | Data umum civitas | nama, email (protected) | getNama, getEmail, getPeran, labelIdentitas | - |
| Mahasiswa | Identitas mahasiswa | nim, angkatan (private) | getNim, getAngkatan, override | Mengakses database |
| Dosen | Identitas dosen | nidn (private) | getNidn, override | Mengakses database |

Contoh relasi yang tidak tepat memakai inheritance: Mahasiswa dengan Database (mahasiswa bukan jenis database).
