# Change Log — Penanganan Perubahan & Bentrok Jadwal Kuliah (Portal Akademik UMM)
**Eksperimen:** A (PRD saja; spesifikasi di `README.md`).

## v1.1.0 — 2026-12-16 (Penyesuaian Stack PHP + Database SQL)
### Ditambahkan
- `README.md`: menyatukan dokumen PRD lengkap (FR-01 s.d. FR-07, persona, user stories, acceptance criteria) beserta instruksi deployment.
- `index.php` & `config.php`: implementasi web menggunakan PHP 8 dengan arsitektur form POST/GET dan koneksi PDO MySQL (dilengkapi fallback JSON lokal agar dapat langsung diuji).
- `database.sql`: skema database relasional MySQL (`mata_kuliah`, `sesi_kelas`, `jadwal_mahasiswa`, `riwayat_perubahan`) lengkap dengan data seed awal.

## v1.0.0 — 2026-11-22 (iterasi pertama)
### Ditambahkan
- Jadwal kuliah dengan format waktu seragam (FR-01).
- Notifikasi dan riwayat perubahan jadwal (FR-02).
- Deteksi bentrok: warna merah + label "BENTROK" + nama mata kuliah yang bertabrakan (FR-03).
- Daftar sesi pengganti kelas paralel dosen yang sama; sesi yang menimbulkan bentrok baru dinonaktifkan (FR-04).
- Pindah sesi dengan pembaruan langsung dan pencatatan riwayat (FR-05).
- Banner perubahan: mata kuliah terdampak, bentrok, langkah lanjutan, status presensi (FR-06).
- Persistensi data; tampilan responsif (FR-07).
### Keputusan & asumsi
- Presensi mengikuti sesi yang dipilih (asumsi, perlu dikonfirmasi BAA).
### Known issues / batasan
- Belum terhubung ke SIAKAD; tidak ada login; tidak ada dialog konfirmasi modal sebelum pindah sesi; hanya satu skenario simulasi perubahan jadwal.
### Status Acceptance Criteria
Belum diuji responden: **Not Tested**.
