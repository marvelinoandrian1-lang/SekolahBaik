# SEKOLAHBAIK USER MANUAL

**SekolahBaik: Sistem Pengaduan Kerusakan Fasilitas Sekolah**

---

**Disusun untuk:** Lingkungan Sekolah (`SCHOOL_NAME`)  
**Tahun:** 2026

> [!NOTE]
> Dokumen ini disusun mengikuti struktur template *User Manual* dengan penyesuaian penuh terhadap fitur, peran pengguna, dan alur kerja aktual pada aplikasi **SekolahBaik**. Penanda `[Screenshot: ...]` dapat Anda isi dengan tangkapan layar aplikasi saat mencetak ke format Word/PDF.

---

## KATA PENGANTAR

Puji dan syukur kehadirat Allah SWT atas segala rahmat, karunia, serta hidayah-Nya sehingga Buku Panduan Pengguna (*User Manual*) **SekolahBaik – Sistem Pengaduan Kerusakan Fasilitas Sekolah** ini dapat diselesaikan dengan baik.

**SekolahBaik** merupakan sistem informasi berbasis web yang dikembangkan untuk mendukung warga sekolah dalam melaporkan dan memantau penanganan kerusakan fasilitas sekolah secara lebih efektif, terstruktur, dan terdokumentasi. Sistem ini hadir sebagai solusi atas proses pelaporan kerusakan fasilitas yang sebelumnya masih dilakukan secara manual, sehingga informasi sering kali sulit ditelusuri dan tindak lanjut perbaikan menjadi kurang optimal.

Melalui **SekolahBaik**, Siswa dan Guru dapat melaporkan kerusakan fasilitas beserta foto bukti awal, memantau status penanganan laporan, serta melihat riwayat tindak lanjut. Guru pembimbing rayon atau penanggung jawab (PJ) ruangan dapat memantau laporan pada ruangan yang menjadi tanggung jawabnya. Petugas Sarpras dapat menindaklanjuti laporan yang ditugaskan kepadanya hingga selesai, sementara Admin dapat mengelola akun, data master sarana prasarana, serta menugaskan Petugas Sarpras.

Buku Panduan Pengguna ini disusun sebagai acuan bagi seluruh pengguna dalam mengoperasikan sistem **SekolahBaik**. Panduan ini mencakup penjelasan mengenai fitur-fitur utama sistem, mulai dari Login, Pelaporan Kerusakan, Pemantauan Laporan Ruangan, Penugasan Petugas, Tindak Lanjut Status Laporan, Pengelolaan Akun dan Data Master, hingga Logout Sistem. Setiap bagian dilengkapi dengan langkah-langkah penggunaan agar mudah dipahami oleh seluruh pengguna.

Akhir kata, semoga Buku Panduan Pengguna **SekolahBaik** ini dapat memberikan manfaat dan membantu seluruh warga sekolah dalam memanfaatkan sistem dengan baik dan optimal.

---

## Daftar Isi

1. [Aplikasi SekolahBaik](#1-aplikasi-sekolahbaik)
2. [User / Pengguna Aplikasi](#2-user--pengguna-aplikasi)
3. [Alur Program](#3-alur-program)
4. [Interface Aplikasi](#4-interface-aplikasi)
   - [4.1. Login User](#41-login-user)
   - [4.2. Logout Sistem](#42-logout-sistem)
   - [4.3. User Siswa](#43-user-siswa)
     - [a. Beranda](#a-beranda)
     - [b. Halaman Buat Pengaduan](#b-halaman-buat-pengaduan)
     - [c. Halaman Laporan Saya](#c-halaman-laporan-saya)
     - [d. Halaman Detail Laporan](#d-halaman-detail-laporan)
   - [4.4. User Guru](#44-user-guru)
     - [a. Fitur Pelaporan Pribadi](#a-fitur-pelaporan-pribadi)
     - [b. Halaman Laporan Ruangan](#b-halaman-laporan-ruangan)
   - [4.5. User Petugas Sarpras](#45-user-petugas-sarpras)
     - [a. Dashboard Petugas & Daftar Semua Laporan](#a-dashboard-petugas--daftar-semua-laporan)
     - [b. Kelola & Tindak Lanjut Laporan](#b-kelola--tindak-lanjut-laporan)
   - [4.6. User Admin](#46-user-admin)
     - [a. Dashboard Admin & Penugasan Petugas](#a-dashboard-admin--penugasan-petugas)
     - [b. Manajemen Akun](#b-manajemen-akun)
     - [c. Data Kategori](#c-data-kategori)
     - [d. Data Gedung](#d-data-gedung)
     - [e. Data Rayon](#e-data-rayon)
     - [f. Data Ruangan](#f-data-ruangan)
     - [g. Data Barang](#g-data-barang)

---

## 1. Aplikasi SekolahBaik

**SekolahBaik** adalah aplikasi berbasis web yang digunakan untuk membantu proses pelaporan dan penanganan kerusakan fasilitas sekolah secara terstruktur. Aplikasi ini dikembangkan untuk memudahkan penyampaian pengaduan oleh warga sekolah, penugasan petugas sarana dan prasarana, pembaruan status perbaikan, serta pencatatan riwayat penanganan hingga fasilitas kembali layak digunakan.

Aplikasi ini menyimpan dan mengelola data pengaduan kerusakan fasilitas, meliputi kategori kerusakan, gedung, rayon, ruangan, data inventaris barang, penugasan petugas, lampiran foto bukti awal dan bukti selesai, serta riwayat perubahan status. Dengan adanya **SekolahBaik**, proses penanganan kerusakan fasilitas menjadi lebih tertib, transparan, dan mudah dipantau.

---

## 2. User / Pengguna Aplikasi

Aplikasi **SekolahBaik** mempunyai empat level pengguna (*role*), yaitu:

1. **Siswa**  
   Dapat membuat pengaduan kerusakan fasilitas dan memantau laporan yang dibuatnya sendiri.
2. **Guru**  
   Memiliki seluruh hak akses Siswa (membuat pengaduan dan melihat laporan miliknya), ditambah kemampuan memantau laporan kerusakan pada ruangan yang rayonnya ia bimbing atau ruangan yang ia pegang langsung sebagai Penanggung Jawab (PJ). Guru tidak dapat mengubah status laporan.
3. **Petugas Sarpras**  
   Dapat melihat seluruh laporan yang masuk dan mengubah status laporan (**hanya** untuk laporan yang memiliki penugasan aktif kepada dirinya).
4. **Admin**  
   Dapat melihat seluruh laporan, mengelola akun pengguna, mengelola seluruh data master (Kategori, Gedung, Rayon, Ruangan, Barang), serta menugaskan atau menugaskan ulang Petugas Sarpras pada laporan. Admin tidak mengubah status perbaikan laporan.

---

## 3. Alur Program

Alur kerja utama pada aplikasi **SekolahBaik** adalah sebagai berikut:

```mermaid
flowchart TD
    A["Pengguna Login (Email & Kata Sandi)"] --> B{"Peran Pengguna"}
    B -->|Siswa / Guru| C["Buat Pengaduan Kerusakan"]
    C --> D["Status: Diajukan (baru)"]
    D --> E["Admin Menugaskan Petugas Sarpras"]
    E --> F["Petugas Sarpras Meninjau Laporan"]
    F -->|Mulai Penanganan| G["Status: Diproses"]
    F -->|Tolak Laporan + Catatan Wajib| H["Status: Ditolak (Final)"]
    G -->|Perbaikan Selesai + Foto Opsional| I["Status: Selesai (Final)"]
    G -->|Tidak Dapat Dilanjutkan + Catatan Wajib| H
    D --> J["Siswa & Guru Memantau Status & Riwayat"]
    G --> J
    I --> J
    H --> J
```

**Ringkasan tahapan status laporan:**
- **Diajukan (`baru`)**: Laporan baru dikirim oleh Siswa atau Guru. Dapat diubah menjadi **Diproses** atau **Ditolak**.
- **Diproses (`diproses`)**: Laporan sedang ditangani oleh Petugas Sarpras yang ditugaskan. Dapat diubah menjadi **Selesai** atau **Ditolak**.
- **Selesai (`selesai`)**: Perbaikan telah selesai (status **final**, tidak dapat diubah lagi).
- **Ditolak (`ditolak`)**: Laporan ditolak dengan catatan alasan wajib dari Petugas Sarpras (status **final**, tidak dapat diubah lagi).

---

## 4. Interface Aplikasi

### 4.1. Login User

Halaman **Login** digunakan untuk masuk ke dalam sistem. Pada **SekolahBaik**, tidak terdapat fitur registrasi mandiri; seluruh akun dibuat dan dikelola oleh **Admin**.

Proses login dapat dilakukan sebagai berikut:
1. Buka web browser (disarankan Google Chrome, Mozilla Firefox, atau Microsoft Edge).
2. Ketikkan alamat aplikasi **SekolahBaik** (contoh pada server lokal: `http://127.0.0.1:8000`).
3. Pilih tab tampilan akses sesuai kebutuhan (**Siswa** atau **Guru & Petugas**). Kedua tab menggunakan proses masuk yang sama dan sistem akan mengarahkan Anda otomatis sesuai peran akun.
4. Masukkan **Email (1)** dan **Kata sandi (2)**.
5. Klik tombol **Masuk sebagai siswa** / **Masuk sebagai guru & petugas (3)**.

> `[Screenshot: Halaman Login SekolahBaik dengan penomoran (1) Email, (2) Kata sandi, (3) Tombol Masuk]`

*Catatan: Jika mengalami kendala masuk, hubungi wali kelas atau bagian tata usaha/Admin sekolah.*

---

### 4.2. Logout Sistem

Untuk keluar dari aplikasi **SekolahBaik**, lakukan langkah berikut:
1. Arahkan kursor ke bagian bawah sidebar kiri (atau buka menu navigasi pada layar kecil).
2. Klik tombol **Keluar (1)**, maka sesi akun Anda akan diakhiri dan diarahkan kembali ke halaman login.

> `[Screenshot: Sidebar kiri dengan sorotan tombol (1) Keluar]`

---

### 4.3. User Siswa

Pada tampilan **RUANG SISWA**, menu navigasi yang tersedia di sidebar kiri adalah **Beranda**, **Laporan saya**, dan **Buat pengaduan**.

#### a. Beranda

Halaman **Beranda** menampilkan ringkasan aktivitas pengaduan milik siswa:
1. **Panel Ajakan & Tombol `+ Buat Pengaduan` (1)**: Pintasan cepat menuju formulir pembuatan laporan.
2. **Kartu Statistik (2)**: Menampilkan jumlah *Total laporan*, *Diajukan* (menunggu peninjauan), *Diproses* (sedang ditangani), dan *Selesai* (sudah diperbaiki). Jika ada laporan yang ditolak, akan tampil catatan informasi di bawah kartu statistik.
3. **Laporan Terbarumu (3)**: Menampilkan maksimal 3 laporan terbaru milik Anda beserta tautan **Lihat semua →** untuk membuka seluruh daftar.

> `[Screenshot: Beranda Siswa dengan penomoran (1) Tombol Buat Pengaduan, (2) Kartu Statistik, (3) Laporan Terbarumu]`

#### b. Halaman Buat Pengaduan

Halaman ini digunakan untuk mengirimkan laporan kerusakan fasilitas sekolah:
1. Isi **Judul laporan (1)** dengan ringkas dan jelas (wajib, maksimal 150 karakter).
2. Isi **Deskripsi (2)** untuk menjelaskan detail kerusakan dan kapan terjadinya (wajib).
3. Pilih **Kategori (3)** kerusakan yang sesuai (wajib).
4. Pilih **Lokasi / ruangan (4)** tempat kerusakan terjadi (wajib).
5. Pilih **Barang (5)** yang rusak jika terkait inventaris tertentu (opsional; daftar barang muncul otomatis setelah ruangan dipilih).
6. Unggah **Foto (6)** bukti awal melalui area dropzone (opsional; format JPG, PNG, atau WebP, maksimal 2 MB, 1 foto).
7. Klik tombol **Kirim pengaduan (7)** untuk mengirim laporan, atau **Batal** untuk kembali ke beranda.

> `[Screenshot: Halaman Buat Pengaduan dengan penomoran (1)–(7) serta panel panduan 01–04 di sisi kanan]`

#### c. Halaman Laporan Saya

Halaman **Laporan saya** menampilkan seluruh laporan yang pernah Anda kirimkan:
1. Gunakan filter **Status (1)** dan **Kategori (2)** atau kotak pencarian tabel untuk menyaring daftar laporan.
2. Pada kolom **Aksi**, klik **Lihat → (3)** pada baris laporan yang ingin dibuka.
3. Jika belum pernah membuat laporan, halaman akan menampilkan status kosong dengan tombol **+ Buat Pengaduan pertama**.

> `[Screenshot: Halaman Laporan Saya dengan penomoran (1) Filter Status, (2) Filter Kategori, (3) Tombol Lihat]`

#### d. Halaman Detail Laporan

Halaman **Detail laporan** menampilkan informasi lengkap suatu pengaduan (hanya baca untuk Siswa):
1. **Informasi Utama & Lokasi (1)**: Nomor laporan (`PG-{tahun}-{id}`), tanggal pengajuan, judul, badge status, kategori, gedung, ruangan, PJ ruangan/rayon, pelapor, deskripsi masalah, dan barang terkait (jika ada).
2. **Foto Bukti (2)**: Menampilkan **Foto bukti awal** dari pelapor dan **Foto bukti selesai** dari petugas (jika tersedia).
3. **Ringkasan & Riwayat (3)**: Kartu status, nama petugas aktif (*atau "Menunggu penugasan"*), waktu pembaruan terakhir, **Riwayat penanganan** secara kronologis beserta catatan, dan **Riwayat penugasan**.
4. Klik **← Kembali** untuk kembali ke daftar laporan.

> `[Screenshot: Halaman Detail Laporan Siswa dengan penomoran (1), (2), (3)]`

---

### 4.4. User Guru

Tampilan **RUANG GURU** menggunakan tata letak yang sama dengan Siswa, dengan satu menu tambahan yaitu **Laporan ruangan**.

#### a. Fitur Pelaporan Pribadi

Guru dapat mengakses menu **Beranda**, **Laporan saya**, dan **Buat pengaduan** dengan cara penggunaan yang sama seperti pada bagian [4.3. User Siswa](#43-user-siswa).

#### b. Halaman Laporan Ruangan

Halaman **Laporan ruangan** digunakan Guru untuk memantau laporan kerusakan pada ruangan yang rayonnya ia bimbing atau ruangan yang dipegang langsung sebagai Penanggung Jawab (PJ):
1. Gunakan filter **Ruangan (1)** dan **Status (2)** atau kolom pencarian tabel untuk menyaring laporan.
2. Tabel menampilkan informasi **Laporan**, **Pelapor**, **Ruangan**, **Barang rusak** (beserta kode inventaris), **Tanggal**, dan **Status**.
3. Klik **Lihat → (3)** untuk membuka halaman detail laporan.

> `[Screenshot: Halaman Laporan Ruangan Guru dengan penomoran (1) Filter Ruangan, (2) Filter Status, (3) Tombol Lihat]`

---

### 4.5. User Petugas Sarpras

Pada tampilan **RUANG PETUGAS**, menu navigasi yang tersedia di sidebar kiri adalah **Dashboard** dan **Semua laporan**.

#### a. Dashboard Petugas & Daftar Semua Laporan

Halaman **Dashboard petugas** menampilkan seluruh laporan masuk beserta ringkasan statusnya:
1. **Ringkasan Pengaduan (1)**: Empat kartu statistik status (*Diajukan*, *Diproses*, *Selesai*, *Ditolak*) beserta total laporan.
2. **Filter Data (2)**: Menyaring tabel berdasarkan **Status**, **Kategori**, **Ruangan**, **Penugasan** (*Semua laporan* atau *Ditugaskan ke saya*), serta rentang **Tanggal mulai** dan **Tanggal akhir**.
3. **Daftar Laporan (3)**: Menampilkan kolom Laporan, Kategori, Pelapor, Ruangan, Tanggal, Status, Petugas aktif, dan tombol **Lihat →** untuk membuka detail laporan.

> `[Screenshot: Dashboard Petugas dengan penomoran (1) Ringkasan Pengaduan, (2) Filter, (3) Tabel Laporan]`

#### b. Kelola & Tindak Lanjut Laporan

Petugas Sarpras hanya dapat memperbarui status pada laporan yang memiliki **penugasan aktif** atas nama dirinya:
1. Buka detail laporan melalui tombol **Lihat →**.
2. Gulir ke bagian **Tindak lanjut**.
3. Pilih **Status laporan (1)** tujuan (*Diproses*, *Selesai*, atau *Ditolak* sesuai aturan transisi status).
4. Jika memilih **Selesai**, Anda dapat mengunggah **Foto bukti selesai (2)** (opsional; format JPG/PNG/WebP, maks. 2 MB).
5. Isi **Catatan tindak lanjut (3)** (*dapat dilihat oleh pelapor; **wajib diisi** apabila status diubah menjadi **Ditolak***).
6. Klik tombol **Simpan pembaruan (4)**.

> `[Screenshot: Form Tindak Lanjut pada Detail Laporan Petugas dengan penomoran (1)–(4)]`

---

### 4.6. User Admin

Pada tampilan **RUANG ADMIN**, menu navigasi di sidebar kiri terdiri dari **Dashboard**, **Semua laporan**, **Akun**, **Kategori**, **Gedung**, **Rayon**, **Ruangan**, dan **Barang**.

#### a. Dashboard Admin & Penugasan Petugas

1. Menu **Dashboard** dan **Semua laporan** menampilkan antrean seluruh laporan beserta filter status, kategori, ruangan, dan rentang tanggal.
2. Untuk menugaskan atau menugaskan ulang petugas, buka detail laporan lalu gulir ke bagian **Tugaskan petugas**:
   - Pilih nama petugas pada dropdown **Petugas Sarpras (1)** (hanya menampilkan akun ber-role *Petugas Sarpras*).
   - Klik **Simpan penugasan (2)**.
   - Jika laporan sebelumnya sudah memiliki petugas aktif, penugasan lama otomatis dinonaktifkan (*is_active = false*) dan tercatat pada **Riwayat penugasan**.

> `[Screenshot: Bagian Tugaskan Petugas pada Detail Laporan Admin dengan penomoran (1) Pilih Petugas, (2) Simpan penugasan]`

#### b. Manajemen Akun

Menu **Akun** digunakan Admin untuk mengelola seluruh akun pengguna (Siswa, Guru, Petugas Sarpras, dan Admin):
1. **Tambah Akun**: Klik tombol tambah akun, lalu isi **Nama (1)**, **Email (2)**, **Peran (3)**, dan **Kata sandi (4)**, kemudian simpan.
2. **Ubah Akun**: Klik tombol edit pada baris akun, ubah data yang diperlukan (kata sandi dapat dikosongkan jika tidak diubah), lalu simpan perubahan.
3. **Hapus Akun**: Klik tombol hapus pada baris akun lalu konfirmasi.  
   *Catatan: Admin tidak dapat menghapus akunnya sendiri atau akun yang masih terkait dengan data lain (rayon, ruangan, laporan, riwayat, penugasan, atau lampiran).*

> `[Screenshot: Halaman Daftar & Form Akun Admin]`

#### c. Data Kategori

Menu **Kategori** digunakan untuk mengelola kategori kerusakan fasilitas (contoh: *Elektronik*, *Furnitur*, *Kelistrikan*, *Sanitasi*, *Bangunan*):
1. **Tambah / Ubah**: Isi **Nama kategori (1)** dan **Deskripsi (2)** (opsional), lalu simpan.
2. **Hapus**: Data kategori yang masih digunakan oleh laporan atau barang akan ditolak penghapusannya dengan pesan pemberitahuan.

#### d. Data Gedung

Menu **Gedung** digunakan untuk mengelola daftar gedung di sekolah:
1. **Tambah / Ubah**: Isi **Nama gedung (1)** dan **Deskripsi (2)** (opsional), lalu simpan.
2. **Hapus**: Gedung yang masih memiliki ruangan tidak dapat dihapus.

#### e. Data Rayon

Menu **Rayon** digunakan untuk mengelola data rayon beserta guru pembimbingnya:
1. **Tambah / Ubah**: Isi **Nama rayon (1)** dan pilih **Guru pembimbing (2)** (hanya akun ber-role *Guru*), lalu simpan.
2. **Hapus**: Rayon yang masih digunakan oleh ruangan tidak dapat dihapus.

#### f. Data Ruangan

Menu **Ruangan** digunakan untuk mengelola ruangan di setiap gedung:
1. **Tambah / Ubah**: Pilih **Gedung (1)**, isi **Nama ruangan (2)** dan **Deskripsi (3)** (opsional).
2. Tentukan penanggung jawab ruangan **(4)** — sistem mewajibkan memilih **tepat salah satu**: melalui **Rayon** *atau* **Guru PJ langsung** (hanya akun ber-role *Guru*).
3. Klik simpan. Ruangan yang masih dipakai oleh laporan atau barang tidak dapat dihapus.

#### g. Data Barang

Menu **Barang** digunakan untuk mengelola inventaris barang di setiap ruangan:
1. **Tambah / Ubah**:
   - Pilih **Ruangan (1)** dan **Kategori (2)**.
   - Isi **Kode inventaris (3)** (wajib dan unik) serta **Nama barang (4)**.
   - Lengkapi detail opsional bila ada: *Merek*, *Model*, *Spesifikasi*, *Nomor seri*, *Tanggal diterima*, *Harga beli*, *Catatan*, serta pilih **Kondisi** (*Baik*, *Rusak Ringan*, atau *Rusak Berat*).
   - Unggah **Foto barang** (opsional) jika diperlukan.
   - Klik simpan.
2. **Detail & Hapus**: Klik detail untuk melihat informasi lengkap barang termasuk fotonya, atau klik hapus untuk menghapus barang (ditolak apabila barang masih terkait dengan laporan).

> `[Screenshot: Halaman Daftar & Form Inventaris Barang Admin]`
