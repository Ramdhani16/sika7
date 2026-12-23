<?php

class DashboardModel
{
    public function __construct(private PDO $pdo) {}

    public function totals(): array
    {
        return $this->pdo->query(
            'SELECT (SELECT COUNT(*) FROM mahasiswa)   AS mahasiswa,
                    (SELECT COUNT(*) FROM prodi)       AS prodi,
                    (SELECT COUNT(*) FROM mata_kuliah) AS matkul,
                    (SELECT COUNT(*) FROM krs)         AS krs'
        )->fetch();
    }

    public function perProdi(): array
    {
        return $this->pdo->query(
            'SELECT p.kode_prodi, p.nama_prodi, COUNT(m.nim) AS jumlah
             FROM prodi p LEFT JOIN mahasiswa m ON m.id_prodi = p.id_prodi
             GROUP BY p.id_prodi, p.kode_prodi, p.nama_prodi
             ORDER BY jumlah DESC, p.kode_prodi'
        )->fetchAll();
    }

    public function terbaru(): array
    {
        return $this->pdo->query(
            'SELECT m.nim, m.nama, p.kode_prodi
             FROM mahasiswa m JOIN prodi p ON p.id_prodi = m.id_prodi
             ORDER BY m.created_at DESC, m.nim DESC LIMIT 5'
        )->fetchAll();
    }
}
