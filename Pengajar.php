<?php

declare(strict_types=1);

interface DapatMengajar
{
    public function mengajar(Kelas $kelas, string $mapel): string;
}

class Pengajar implements DapatMengajar
{
    public function __construct(
        public readonly string $nip,
        public string $nama,
    ) {
    }

    public function mengajar(Kelas $kelas, string $mapel): string
    {
        return "{$this->nama} mengajar {$mapel} di kelas {$kelas->getNama()}";
    }
}
