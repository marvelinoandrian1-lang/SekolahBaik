# UI Map SekolahBaik (dari desain Figma)

Dokumen ini ringkasan gaya tampilan dari file Figma (19 frame), dibaca langsung dari file pada 29 November 2026. Figma hanya REFERENSI gaya: warna, font, layout, dan komponen. Aturan, field, dan alur tetap mengikuti spesifikasi proyek. Tidak perlu pixel-perfect, yang penting kesan dan polanya mirip.

## 1. Design tokens

Simpan sebagai CSS variables di public/css/sekolahbaik.css, lalu timpa variabel Bootstrap seperlunya (--bs-primary, --bs-body-bg, --bs-body-color, --bs-border-color, --bs-border-radius).

```
:root {
  --sb-primary: #245de8;
  --sb-primary-dark: #143eae;      /* panel biru di halaman login */
  --sb-primary-soft: #edf3ff;      /* menu aktif, label peran, badge Diproses */
  --sb-primary-softer: #eaf1ff;    /* panel ajakan di beranda */

  --sb-bg: #f5f7fb;                /* latar halaman */
  --sb-surface: #ffffff;           /* kartu, sidebar, topbar, input */
  --sb-surface-alt: #f7f9fd;       /* kartu ajakan di sidebar */
  --sb-table-head: #f7f9fc;

  --sb-text: #172b4d;
  --sb-muted: #64748b;
  --sb-border: #e5eaf2;            /* kartu, pemisah, filter */
  --sb-input-border: #d7dfeb;      /* input, select, textarea */

  --sb-dropzone-bg: #f8fafe;
  --sb-dropzone-border: #abc1f8;

  /* badge status: latar, teks */
  --sb-diajukan-bg: #fff5db;  --sb-diajukan-text: #8b5b00;  --sb-diajukan-num: #946300;
  --sb-diproses-bg: #edf3ff;  --sb-diproses-text: #2456c8;  --sb-diproses-num: #245de8;
  --sb-selesai-bg:  #e7f7ef;  --sb-selesai-text:  #147647;
  --sb-ditolak-bg:  #fdeded;  --sb-ditolak-text:  #b43131;

  --sb-warning-bg: #fff8e8;  --sb-warning-text: #805c10;   /* kotak 'Utamakan keselamatan' */

  /* teks di atas panel biru login */
  --sb-on-primary-1: #bdceff;  --sb-on-primary-2: #dae5ff;  --sb-on-primary-3: #e2eaff;  --sb-on-primary-4: #bfcfff;
}
```

Radius: tombol dan input 8px; menu sidebar 9px; tab login 7px; badge 6px; kartu 12px; dropzone 10px; foto login 16px.
Bayangan: tidak dipakai, kartu dibedakan dengan border 1px.

## 2. Tipografi

Font Inter (Google Fonts via CDN, fallback system-ui, sans-serif). line-height 1.45.

| Elemen | Ukuran | Berat | Warna |
| --- | --- | --- | --- |
| Logo sidebar 'sekolahbaik' | 25px | Bold | primary |
| Judul panel login | 43px | Bold | putih |
| Judul form login | 30px | Bold | text |
| Judul halaman | 28px | Bold | text |
| Judul kartu | 17-18px | Semi Bold | text |
| Judul panel ajakan | 23px | Semi Bold | text |
| Angka statistik | 30px | Bold | text (atau warna status) |
| Teks isi, input | 13-14px | Regular | text / muted |
| Label form, menu | 13px | Medium (aktif: Semi Bold) | text / muted |
| Teks bantu, meta | 11-12px | Regular | muted |
| Kepala tabel | 10px | Semi Bold, huruf kapital | muted |
| Badge status | 11px | Medium | sesuai status |

## 3. Layout

- Halaman aplikasi: sidebar kiri 244px (putih, padding 24, jarak antar elemen 12) + area utama.
- Area utama: topbar tinggi 80px putih (kiri 'Sistem Pengaduan Fasilitas Sekolah' 14px Semi Bold; kanan '{Peran} / {Nama}' 12px muted), isi halaman padding 40 dengan jarak antar blok 24, lalu footer (kiri '© 2026 sekolahbaik · {nama sekolah}', kanan 'Bersama merawat ruang belajar.', 11px muted).
- Login: dua panel penuh tinggi. Kiri 660px biru primary-dark (padding 64): logo, 'RUANG PEDULI SEKOLAH' 11px, judul 43px 'Sekolah nyaman. Belajar lebih tenang.', paragraf, (foto sekolah di Figma TIDAK dipakai; ganti dengan kartu ikon sederhana atau biarkan ruangnya kosong), langkah '01 Laporkan 02 Kami tangani 03 Selesai', nama sekolah. Kanan 780px putih (padding 110, konten di tengah vertikal): label kecil 'SELAMAT DATANG KEMBALI', judul, subjudul, tab pilihan akses, form, kotak bantuan.
- Halaman Buat pengaduan: dua kolom. Kartu form (lebar utama) + kartu panduan di kanan (judul 'Laporan yang baik, penanganan lebih cepat.', daftar 01 sampai 04 dengan nomor Bold primary, kotak peringatan keselamatan kuning).
- Responsif: di layar kecil sidebar menjadi menu yang bisa dibuka-tutup (offcanvas Bootstrap), kartu statistik 2 kolom lalu 1 kolom, tabel boleh di-scroll horizontal, panel login bertumpuk (panel biru jadi header ringkas).

## 4. Komponen

- **Sidebar:** logo + tagline 'Fasilitas terawat, belajar nyaman.' (10px muted); label peran (latar primary-soft, radius 8, padding 10, teks 10px Semi Bold primary huruf kapital, mis. RUANG SISWA); pemisah 1px; item menu (padding 13, radius 9, 13px; aktif: latar primary-soft + teks primary Semi Bold; tidak aktif: teks muted Medium); kartu ajakan (latar surface-alt, radius 12, padding 16: 'Sekolah nyaman, mulai dari kita.' 14px Semi Bold + 'Laporkan kerusakan agar segera ditangani.' 11px muted); tombol Keluar di bawah (13px muted, tanpa latar).
- **Tombol utama:** latar primary, teks putih 13px Semi Bold, padding 12x18 (di form 13x20), radius 8. **Tombol sekunder:** putih, border 1px border, teks text 13px Semi Bold.
- **Kartu:** putih, border 1px border, radius 12, padding 24.
- **Kartu statistik:** empat kolom jarak 16. Label 12px Medium muted, angka 30px Bold, keterangan 11px muted. Warna angka: Total = text, Diajukan = diajukan-num, Diproses = diproses-num, Selesai = selesai-text.
- **Panel ajakan (beranda siswa):** latar primary-softer, border, radius 12, padding 24; judul 23px, teks 14px muted, deretan langkah 10px Semi Bold primary huruf kapital.
- **Input, select, textarea:** putih, border 1px input-border, radius 8, padding 14, teks 13px; label di atasnya 13px Medium dengan jarak 8; textarea tinggi minimal 105px; select memakai panah kecil di kanan (form-select Bootstrap, gayanya disamakan). Tanda bintang pada label wajib.
- **Dropzone foto:** latar dropzone-bg, border 1px putus-putus dropzone-border, radius 10, padding 18, teks tengah '↑ Unggah foto atau tarik ke sini' (13px Semi Bold primary) + teks bantu 11px muted. Setelah dipilih: pratinjau 100x70 radius 10, nama berkas 12px Medium, info '{ukuran} · ✓ Berhasil diunggah' 11px hijau (selesai-text).
- **Badge status:** padding 5x10, radius 6, 11px Medium, isi '● {Label}', warna sesuai token status. Label di UI: baru = Diajukan, diproses = Diproses, selesai = Selesai, ditolak = Ditolak. Wajib satu komponen Blade (status-badge) yang dipakai di semua halaman.
- **Chip filter status** (halaman Laporan saya): deretan kotak padding 12, radius 8, 12px Medium, berisi '{Status} {jumlah}'. Aktif: latar primary-soft + teks primary; lain: putih + teks muted.
- **Tabel daftar:** di dalam kartu. Judul kartu (17px Semi Bold) + jumlah ('8 laporan', 12px muted); baris pencarian ('⌕ Cari judul atau nomor laporan') + select status; kepala tabel latar table-head padding 12; baris padding 10x12: kolom LAPORAN (judul 12px Semi Bold, di bawahnya nomor 10px muted), LOKASI, TANGGAL, STATUS (badge), AKSI ('Lihat →' 11px Semi Bold primary). Footer tabel: 'Menampilkan N dari N laporan' kiri, pagination '‹ 1 ›' kanan (12px Semi Bold primary). Terapkan gaya ini ke DataTables (matikan gaya bawaan yang bertabrakan).
- **Kotak peringatan:** latar warning-bg, border, radius 12, padding 24, teks warning-text (judul 13px Semi Bold, isi 12px).
- **Pesan sukses (flash/toast):** bilah di atas isi halaman dengan awalan '✓', contoh 'Pengaduan berhasil dikirim. Terima kasih sudah peduli pada sekolah!' dan 'Pembaruan berhasil disimpan. Status dan catatan sudah dapat dilihat siswa.' Warna hijau lembut (selesai-bg + selesai-text). Notifikasi kecil 'Catatan tindak lanjut berhasil disimpan.' dengan tombol Tutup.
- **Empty state:** ikon besar di tengah, 'Belum ada laporan, nih.', penjelasan singkat, tombol '+ Buat Pengaduan pertama'.
- **Ikon:** Figma memakai karakter unicode (▦ ☷ ＋ ↪ → ⌕ ⌄ ●). Boleh diganti ikon Bootstrap Icons yang setara.

## 5. Peta frame ke halaman

| Frame Figma | Halaman / route | Role |
| --- | --- | --- |
| 01 Login siswa, 02 Login petugas | /login (satu halaman, satu proses login; dua tab hanya mengubah teks. Tab pertama 'Siswa', tab kedua dilabeli 'Guru & Petugas' untuk Guru pembimbing/PJ, Petugas Sarpras, dan Admin) | semua |
| 03 Beranda siswa | beranda | Siswa, Guru |
| 04 Buat pengaduan | form buat laporan | Siswa, Guru |
| 05 Laporan saya | daftar laporan milik sendiri | Siswa, Guru |
| 06 Detail laporan siswa | detail laporan (hanya baca) | Siswa, Guru, Admin |
| 07 Dashboard petugas | dashboard + daftar semua laporan | Petugas |
| 08 Kelola laporan | detail laporan + form tindak lanjut | Petugas |
| 09 Pembaruan tersimpan, 10 Pengaduan terkirim, 18 Notifikasi pembaruan | pesan sukses setelah simpan | semua |
| 11 Belum ada laporan | empty state Laporan saya | Siswa, Guru |
| 12, 15, 19 | kondisi setelah mengirim laporan (daftar, beranda, detail baru) | Siswa |
| 13 Status selesai sebelum disimpan, 14 Dashboard setelah pembaruan | kondisi form dan dashboard petugas | Petugas |
| 16 Filter laporan elektronik | tampilan hasil filter ('2 hasil · Reset filter') | Petugas |
| 17 Pilihan status | dropdown ubah status | Petugas |

**Tidak ada frame untuk Admin dan Guru.** Admin memakai layout Petugas (label peran RUANG ADMIN) dengan kartu, tabel, dan form bergaya sama. Guru memakai layout Siswa (label RUANG GURU) dengan satu menu tambahan 'Laporan ruangan'.

Menu sidebar per role:
- Siswa: Beranda, Laporan saya, Buat pengaduan
- Guru: Beranda, Laporan saya, Buat pengaduan, Laporan ruangan
- Petugas: Dashboard, Semua laporan
- Admin: Dashboard, Semua laporan, Akun, Kategori, Gedung, Rayon, Ruangan, Barang

## 6. Isi halaman penting

- **Beranda siswa:** 'Selamat pagi, {nama}' (28px Bold) + 'Yuk, ikut jaga fasilitas sekolah tetap nyaman.'; tombol '+ Buat Pengaduan' di kanan; panel ajakan; empat kartu (Total laporan, Diajukan 'Menunggu peninjauan', Diproses 'Sedang ditangani', Selesai 'Sudah diperbaiki'); kartu 'Laporan terbarumu' berisi tiga laporan terbaru (judul 14px Semi Bold, meta 'PG-2026-025 • Ruang XI IPA 2 • 24 Nov 2026' 11px muted, badge, panah →) dan tombol 'Lihat semua →'; catatan kecil bila ada laporan ditolak.
- **Detail laporan:** tombol '← Kembali ke laporan saya'; judul 'Detail laporan'; 'PG-2026-025 · Diajukan pada 24 November 2026, 08.10 WIB'; judul laporan + badge + kategori + lokasi; foto pelapor; 'Deskripsi masalah'; 'Dilaporkan oleh {nama}'; kartu 'Ringkasan laporan' (Status, Petugas atau 'Menunggu penugasan', Diperbarui); 'Riwayat penanganan' berupa daftar kronologis (tanggal · jam, catatan, badge status).
- **Dashboard petugas:** judul 'Dashboard petugas' + subjudul; 'RINGKASAN PENGADUAN' dengan tanggal dan 'Total N laporan'; kartu Diajukan 'Perlu ditinjau', Diproses 'Dalam penanganan', Selesai 'Fasilitas diperbaiki', Ditolak 'Tidak memenuhi kriteria'; kartu 'Laporan terbaru' dengan pencarian, filter Kategori, Lokasi, Status; kolom LAPORAN (judul + 'PG-... · pelapor'), KATEGORI, LOKASI, TANGGAL, STATUS, AKSI.
- **Kelola laporan:** detail yang sama, ditambah kartu 'Tindak lanjut': 'Status laporan' (select), 'Catatan tindak lanjut' (textarea) dengan bantuan 'Catatan dapat dilihat oleh siswa.', tombol 'Simpan pembaruan', bantuan 'Pilih status Selesai untuk menutup laporan.'. Dropdown status berjudul 'PERBARUI STATUS' dan menandai status saat ini ('● Diproses · status saat ini'). Setelah laporan Selesai, form diganti pesan 'Laporan ini telah diselesaikan.'

## 7. Penyesuaian terhadap Figma

- Hapus tanda wajib (*) pada foto; foto opsional, 1 foto, JPG/PNG/WebP, maks 2 MB. Ganti teks bantu dropzone sesuai itu.
- Tambah field 'Barang (opsional)' di bawah Lokasi pada form Buat pengaduan, bergantung pada ruangan.
- Login memakai email saja (label 'Email'), bukan 'NIS / Email'. Kelas dan NIS tidak ditampilkan; yang tampil '{Peran} / {Nama}'.
- Tab login: 'Siswa' dan 'Guru & Petugas' (Figma hanya punya Siswa dan Petugas, padahal Guru pembimbing/PJ dan Admin juga perlu login). Tab hanya mengganti teks (label kolom, tombol 'Masuk sebagai siswa' atau 'Masuk', kalimat bantuan) dan TIDAK membatasi akun: akun role apa pun bisa masuk lewat tab mana pun, lalu diarahkan sesuai role akunnya.
- Nama sekolah di footer dan panel login dibaca dari config (SCHOOL_NAME), jangan ditulis langsung. Di Figma nama sekolahnya tidak konsisten ('SMA Negeri 3 Bandung' di sebagian besar frame, 'SMK wikrama' di satu frame). Nama yang benar adalah 'SMK Wikrama Bogor': isi SCHOOL_NAME='SMK Wikrama Bogor' di .env dan .env.example, dan jadikan itu nilai bawaan di config.
- Foto sekolah di panel login TIDAK dipakai dan tidak perlu diekspor. Panel kiri cukup berlatar biru primary-dark (boleh gradien tipis) dengan logo, judul, paragraf, dan langkah 01-02-03. Jangan membuat referensi ke berkas gambar sekolah.
- Label status baru ditampilkan 'Diajukan'. Nilai di database tetap baru.
