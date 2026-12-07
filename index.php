<?php

declare(strict_types=1);

require_once __DIR__ . '/Siswa.php';
require_once __DIR__ . '/Kelas.php';
require_once __DIR__ . '/WaliKelas.php';
require_once __DIR__ . '/Jadwal.php';

$kelas = new Kelas('X PTI A');
$siswa1 = new Siswa('NIS001', 'Andi');
$siswa2 = new Siswa('NIS002', 'Valentina Febyola Kurniawaty');

$kelas->tambahSiswa($siswa1);
$kelas->tambahSiswa($siswa2);

$waliKelas = new WaliKelas('NIP101', 'Rina Kartika', $kelas);
$jadwal = new Jadwal($kelas);
$jadwal->tambahSesi('Senin', '08:00 - 09:40', 'Pemrograman Berorientasi Objek', $waliKelas);

echo "Kelas: {$kelas->getNama()}\n";
echo "Jumlah Siswa: " . $kelas->jumlahSiswa() . "\n";
echo "Daftar Nama: " . implode(', ', $kelas->daftarNama()) . "\n";
echo "Wali Kelas: {$waliKelas->nama}\n";
echo $waliKelas->mengajar($kelas, 'Pemrograman Berorientasi Objek') . "\n";
