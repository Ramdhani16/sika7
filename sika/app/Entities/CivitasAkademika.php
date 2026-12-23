<?php

class CivitasAkademika
{
    public function __construct(
        protected string $nama,
        protected string $email
    ) {}

    public function getNama(): string { return $this->nama; }
    public function getEmail(): string { return $this->email; }
    public function getPeran(): string { return 'Civitas Akademika'; }

    public function labelIdentitas(): string
    {
        return $this->nama . ' <' . $this->email . '>';
    }
}
