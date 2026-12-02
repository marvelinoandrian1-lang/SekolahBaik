# SekolahBaik

Website pengaduan kerusakan fasilitas sekolah untuk siswa dan guru, dengan alur tindak lanjut oleh Petugas Sarpras dan pengelolaan oleh Admin.

## Kebutuhan

- PHP 8.3 atau lebih baru dengan ekstensi `pdo_mysql`; aktifkan `pdo_sqlite` dan `sqlite3` untuk menjalankan pengujian.
- Composer 2.
- MySQL 8 atau MySQL yang disediakan Laragon.
- Windows dan Laragon direkomendasikan untuk lingkungan pengembangan lokal.

## Instalasi lokal

1. Pastikan Laragon/MySQL berjalan dan buat database `sekolahbaik` dengan charset `utf8mb4`.
2. Dari folder proyek, pasang dependensi PHP dan salin konfigurasi lingkungan:

   ```powershell
   composer install
   Copy-Item .env.example .env
   ```

   Jika `.env` sudah tersedia, jangan salin ulang. Sesuaikan `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, dan `DB_PASSWORD` dengan MySQL lokal.
3. Pastikan `.env` menggunakan `SESSION_DRIVER=file`, `CACHE_STORE=file`, `QUEUE_CONNECTION=sync`, dan isi `SCHOOL_NAME` sesuai nama sekolah.
4. Buat kunci aplikasi, buat tabel, dan isi data demo:

   ```powershell
   php artisan key:generate
   php artisan migrate --seed
   ```

5. Buat tautan untuk foto barang pada disk publik, lalu jalankan server lokal:

   ```powershell
   php artisan storage:link
   php artisan serve
   ```

   Buka `http://127.0.0.1:8000`. Foto laporan disimpan privat dan hanya disajikan melalui endpoint yang memeriksa hak akses.

## Akun demo

Semua akun demo menggunakan kata sandi `password`.

| Role | Email |
| --- | --- |
| Admin | `admin@sekolahbaik.test` |
| Petugas Sarpras | `petugas1@sekolahbaik.test`, `petugas2@sekolahbaik.test` |
| Guru | `guru1@sekolahbaik.test`, `guru2@sekolahbaik.test`, `guru3@sekolahbaik.test` |
| Siswa | `siswa1@sekolahbaik.test`, `siswa2@sekolahbaik.test`, `siswa3@sekolahbaik.test`, `siswa4@sekolahbaik.test` |

Akun dan kata sandi demo hanya untuk pengembangan lokal. Jangan gunakan pada lingkungan produksi.

## Ringkasan fitur

- Login untuk seluruh role; akun dibuat dan dikelola Admin.
- Siswa dan Guru membuat laporan kerusakan dengan kategori, ruangan, barang opsional, serta foto bukti awal.
- Siswa melihat laporannya sendiri. Guru juga dapat memantau laporan pada rayon bimbingan dan ruangan yang menjadi tanggung jawabnya.
- Petugas Sarpras melihat semua laporan dan hanya dapat mengubah status laporan yang ditugaskan aktif kepadanya.
- Admin mengelola akun dan data master serta menugaskan atau menugaskan ulang Petugas Sarpras.
- Riwayat status dan penugasan ditampilkan pada detail laporan; foto bukti selesai dapat disertakan saat laporan diselesaikan.

## Di luar cakupan

Grafik, ekspor PDF/Excel, aplikasi mobile, notifikasi otomatis, chat, penjadwalan teknisi, biaya perbaikan, registrasi mandiri, lupa kata sandi, verifikasi email, fitur remember me, dan API.

## Pengujian

Jalankan pengujian dengan:

```powershell
php artisan test --compact
```

Pengujian menggunakan SQLite `:memory:` dan tidak mengubah database MySQL lokal.
