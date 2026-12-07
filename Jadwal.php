<?php

declare(strict_types=1);

require_once __DIR__ . '/Kelas.php';
require_once __DIR__ . '/Pengajar.php';

final class SesiJadwal
{
    public function __construct(
        public readonly string $hari,
        public readonly string $jam,
        public readonly string $mapel,
        public readonly Pengajar $pengajar,
    ) {
    }
}

class Jadwal
{
    /** @var list<SesiJadwal> */
    private array $sesi = [];

    public function __construct(
        public readonly Kelas $kelas,
    ) {
    }

    public function tambahSesi(string $hari, string $jam, string $mapel, Pengajar $pengajar): void
    {
        $this->sesi[] = new SesiJadwal($hari, $jam, $mapel, $pengajar);
    }

    /** @return list<SesiJadwal> */
    public function getSesi(): array
    {
        return $this->sesi;
    }
}
