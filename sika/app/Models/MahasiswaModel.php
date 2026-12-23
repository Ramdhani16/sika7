<?php

class MahasiswaModel
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        $sql = 'SELECT m.nim, m.nama, m.email, m.angkatan, p.kode_prodi, p.nama_prodi
                FROM mahasiswa m
                JOIN prodi p ON p.id_prodi = m.id_prodi
                ORDER BY m.nim';
        return $this->pdo->query($sql)->fetchAll();
    }

    public function find(string $nim): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT nim, nama, email, angkatan, id_prodi FROM mahasiswa WHERE nim = :nim'
        );
        $stmt->execute(['nim' => $nim]);
        return $stmt->fetch() ?: null;
    }

    public function create(array $data): bool
    {
        $sql = 'INSERT INTO mahasiswa (nim, nama, email, angkatan, id_prodi)
                VALUES (:nim, :nama, :email, :angkatan, :id_prodi)';
        return $this->pdo->prepare($sql)->execute($data);
    }

    public function update(array $data): bool
    {
        $sql = 'UPDATE mahasiswa
                SET nama = :nama, email = :email, angkatan = :angkatan, id_prodi = :id_prodi
                WHERE nim = :nim';
        return $this->pdo->prepare($sql)->execute($data);
    }

    public function delete(string $nim): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM mahasiswa WHERE nim = :nim');
        return $stmt->execute(['nim' => $nim]);
    }
}
