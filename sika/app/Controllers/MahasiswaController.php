<?php

class MahasiswaController
{
    public function __construct(
        private MahasiswaModel $model,
        private ProdiModel $prodi
    ) {}

    public function index(): void
    {
        $mahasiswa = $this->model->all();
        $prodiList = $this->prodi->all();
        $status = input($_GET, 'status');
        require __DIR__ . '/../Views/mahasiswa/index.php';
    }

    public function create(): void
    {
        $errors = [];
        $data = ['nim' => '', 'nama' => '', 'email' => '', 'angkatan' => '', 'id_prodi' => ''];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            foreach (array_keys($data) as $key) {
                $data[$key] = input($_POST, $key);
            }
            $errors = $this->validate($data);
            if (!$errors && $this->simpan('create', $data, $errors)) {
                $this->redirect('tambah');
            }
        }

        $prodiList = $this->prodi->all();
        require __DIR__ . '/../Views/mahasiswa/create.php';
    }

    public function edit(): void
    {
        $nim = input($_GET, 'nim');
        $data = $nim === '' ? null : $this->model->find($nim);
        if ($data === null) {
            http_response_code(404);
            $pesan = 'Data mahasiswa tidak ditemukan.';
            require __DIR__ . '/../Views/errors/pesan.php';
            return;
        }
        $errors = [];

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            // NIM diambil dari record yang sudah ada, bukan dari form
            foreach (['nama', 'email', 'angkatan', 'id_prodi'] as $key) {
                $data[$key] = input($_POST, $key);
            }
            $errors = $this->validate($data);
            if (!$errors && $this->simpan('update', $data, $errors)) {
                $this->redirect('ubah');
            }
        }

        $prodiList = $this->prodi->all();
        require __DIR__ . '/../Views/mahasiswa/edit.php';
    }

    public function delete(): void
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            http_response_code(405);
            header('Allow: POST');
            exit('Method tidak diizinkan.');
        }
        $nim = input($_POST, 'nim');
        if ($nim === '') {
            http_response_code(400);
            exit('NIM tidak valid.');
        }
        $this->model->delete($nim);
        $this->redirect('hapus');
    }

    private function simpan(string $operasi, array $data, array &$errors): bool
    {
        try {
            return $this->model->{$operasi}($data);
        } catch (PDOException $ex) {
            if ($ex->getCode() !== '23000') {
                throw $ex;
            }
            $errors[] = 'NIM atau email sudah digunakan.';
            return false;
        }
    }

    private function redirect(string $status): never
    {
        header('Location: index.php?action=index&status=' . $status);
        exit;
    }

    private function validate(array $data): array
    {
        $errors = [];
        if (!preg_match('/^\d{8}$/', (string) $data['nim'])) {
            $errors[] = 'NIM wajib 8 digit angka.';
        }
        $panjang = mb_strlen($data['nama']);
        if ($panjang < 3 || $panjang > 100) {
            $errors[] = 'Nama harus 3 sampai 100 karakter.';
        }
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL) || strlen($data['email']) > 100) {
            $errors[] = 'Email tidak valid.';
        }
        $tahun = (string) $data['angkatan'];
        if (!ctype_digit($tahun) || $tahun < 2000 || $tahun > (int) date('Y') + 1) {
            $errors[] = 'Angkatan tidak valid.';
        }
        $idProdi = (string) $data['id_prodi'];
        if (!ctype_digit($idProdi) || !$this->prodi->exists((int) $idProdi)) {
            $errors[] = 'Program studi tidak valid.';
        }
        return $errors;
    }
}
