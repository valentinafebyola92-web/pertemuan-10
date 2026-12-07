# Narasi Kebutuhan & Noun Analysis Proyek Kelompok

* **Nama:** Valentina Febyola Kurniawaty
* **NIM:** 24.24.033026
* **Program Studi:** Pendidikan Teknologi Informasi
* **Fakultas:** Fakultas Bahasa Ilmu Pengetahuan dan Teknologi
* **Institusi:** Universitas Muhammadiyah Palangkaraya

## Narasi Kebutuhan Sistem
Sistem informasi akademik mini ini dirancang untuk membantu pengelolaan data kelas, siswa, pengajar, wali kelas, dan jadwal pembelajaran secara terstruktur. Dalam operasionalnya, sebuah kelas menampung sejumlah siswa yang terdaftar berdasarkan nomor induk siswa dan nama lengkap. Objek siswa dapat dibuat secara mandiri dan ditambahkan ke dalam satu atau lebih kelas tanpa kehilangan identitas dasarnya apabila kelas diubah atau diperbarui. Selain itu, sistem mencatat pengajar yang mengampu mata pelajaran tertentu pada kelas tersebut, termasuk wali kelas yang membina kelas tertentu. Jadwal pembelajaran disusun per kelas dengan memuat rincian hari, jam, mata pelajaran, dan pengajar yang bertugas. Dengan pemodelan berorientasi objek yang jelas melalui diagram kelas UML, setiap entitas memiliki tanggung jawab yang terpisah sehingga pengembangan fitur lanjutan, pemeliharaan kode, dan pengujian unit dapat dilakukan lebih mudah oleh seluruh anggota kelompok.

## Noun Analysis (Kandidat Class, Atribut & Relasi)
* **Kelas:** `nama`, daftar `Siswa` (relasi agregasi `1` ke `0..*` dengan `Siswa`).
* **Siswa:** `nis`, `nama` (diakses melalui `getNis()` dan `getNama()`).
* **Pengajar / WaliKelas:** `nip`, `nama`, `kelasBinaan` (`WaliKelas` mewarisi `Pengajar` / generalisasi, serta mengimplementasikan kontrak `DapatMengajar` / realisasi).
* **Jadwal & SesiJadwal:** `kelas`, `hari`, `jam`, `mapel`, `pengajar` (relasi komposisi antara jadwal dan sesi jadwal yang dibentuk di dalamnya).
