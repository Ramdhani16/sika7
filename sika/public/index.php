<?php
// Front controller: satu-satunya pintu masuk aplikasi
require_once __DIR__ . '/../app/Core/helpers.php';
require_once __DIR__ . '/../app/Core/Database.php';
require_once __DIR__ . '/../app/Models/MahasiswaModel.php';
require_once __DIR__ . '/../app/Models/ProdiModel.php';
require_once __DIR__ . '/../app/Models/DashboardModel.php';
require_once __DIR__ . '/../app/Controllers/MahasiswaController.php';
require_once __DIR__ . '/../app/Controllers/DashboardController.php';

$action = $_GET['action'] ?? 'dashboard';
$allowed = ['dashboard', 'index', 'create', 'edit', 'delete'];

if (!is_string($action) || !in_array($action, $allowed, true)) {
    http_response_code(404);
    $pesan = 'Halaman tidak ditemukan.';
    require __DIR__ . '/../app/Views/errors/pesan.php';
    exit;
}

try {
    $config = require __DIR__ . '/../config/config.php';
    $pdo = (new Database($config))->pdo();
    $mahasiswa = new MahasiswaController(new MahasiswaModel($pdo), new ProdiModel($pdo));

    switch ($action) {
        case 'dashboard': (new DashboardController(new DashboardModel($pdo)))->index(); break;
        case 'index':     $mahasiswa->index(); break;
        case 'create':    $mahasiswa->create(); break;
        case 'edit':      $mahasiswa->edit(); break;
        case 'delete':    $mahasiswa->delete(); break;
    }
} catch (PDOException $ex) {
    error_log($ex->getMessage());
    http_response_code(500);
    $pesan = 'Database tidak dapat diakses. Pastikan MySQL aktif dan config.php benar.';
    require __DIR__ . '/../app/Views/errors/pesan.php';
}
