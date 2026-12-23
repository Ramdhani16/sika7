# Security Responsibility Matrix

| Kontrol | Lokasi | Cara verifikasi | Status |
|---|---|---|---|
| Action allow-list | Router | ?action=acak menghasilkan 404 | PASS |
| HTTP method check | Controller delete | GET ke delete menghasilkan 405 | PASS |
| Server validation | Controller | Email invalid ditolak | PASS |
| Prepared statement | Model | Code review + uji | PASS |
| Output encoding | View | Input <b>..</b> tampil sebagai teks | PASS |
| Secret hygiene | config/, .gitignore | git status tidak memuat config.php | PASS |
| Least privilege DB | Akun sika_app | SHOW GRANTS: SELECT, INSERT, UPDATE, DELETE pada sika_mvc | PASS di lingkungan uji; terapkan di komputer lokal |

Security debt: CSRF, autentikasi, dan otorisasi belum ada.
