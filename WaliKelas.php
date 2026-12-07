<?php

declare(strict_types=1);

require_once __DIR__ . '/Pengajar.php';
require_once __DIR__ . '/Kelas.php';

class WaliKelas extends Pengajar
{
    public function __construct(
        string $nip,
        string $nama,
        public ?Kelas $kelasBinaan = null,
    ) {
        parent::__construct($nip, $nama);
    }

    public function tetapkanKelas(Kelas $kelas): void
    {
        $this->kelasBinaan = $kelas;
    }
}
