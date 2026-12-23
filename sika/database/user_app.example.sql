-- Akun least privilege. Ganti password sebelum dijalankan, samakan dengan config.php
CREATE USER IF NOT EXISTS 'sika_app'@'localhost' IDENTIFIED BY 'GANTI_PASSWORD';
GRANT SELECT, INSERT, UPDATE, DELETE ON sika_mvc.* TO 'sika_app'@'localhost';
