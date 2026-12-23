# MVC Request Trace: edit mahasiswa (index.php?action=edit&nim=24010001)

1. Browser mengirim GET ke public/index.php.
2. Router memeriksa action terhadap allow-list.
3. Config dibaca, Database membuat PDO.
4. Router membuat Model, lalu menyuntikkannya ke MahasiswaController.
5. Controller edit() mengambil nim dari query string.
6. MahasiswaModel::find() menjalankan prepared statement.
7. Jika tidak ada data: response 404.
8. Controller mengambil daftar prodi dari ProdiModel.
9. View edit.php merender form; semua nilai melewati e().
10. HTML dikirim ke browser.

Saat POST: validasi server, update() lewat prepared statement, lalu redirect (Post/Redirect/Get).
