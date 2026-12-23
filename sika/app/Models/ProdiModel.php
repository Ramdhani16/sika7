<?php

class ProdiModel
{
    public function __construct(private PDO $pdo) {}

    public function all(): array
    {
        return $this->pdo
            ->query('SELECT id_prodi, kode_prodi, nama_prodi FROM prodi ORDER BY id_prodi')
            ->fetchAll();
    }

    public function exists(int $id): bool
    {
        $stmt = $this->pdo->prepare('SELECT 1 FROM prodi WHERE id_prodi = :id');
        $stmt->execute(['id' => $id]);
        return (bool) $stmt->fetchColumn();
    }
}
