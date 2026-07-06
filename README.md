# 📚 Sistem Informasi Perpustakaan Digital UIN Gusdur

## 📝 Deskripsi Project
**Sistem Informasi Perpustakaan Digital UIN KH. Abdurrahman Wahid Pekalongan** adalah aplikasi web manajemen perpustakaan modern yang dibangun untuk memenuhi tugas akhir praktikum pemrograman web (Pertemuan 15). 

Aplikasi ini mempermudah admin perpustakaan dalam mengelola katalog buku, database anggota, serta mencatat transaksi peminjaman dan pengembalian buku secara real-time. Antarmuka aplikasi dirancang ulang secara menyeluruh menggunakan Tailwind CSS agar memiliki tampilan yang premium, interaktif, responsif, serta nyaman digunakan baik di perangkat desktop maupun mobile.

---

## 💻 Tech Stack
Aplikasi ini dibangun menggunakan teknologi modern berikut:
* **Framework Backend**: Laravel 12.x (PHP 8.2+)
* **Starter Kit & Auth**: Laravel Breeze (Blade & Alpine.js)
* **Frontend Styling**: Tailwind CSS v4.0 (Vite Asset Bundler)
* **Databases**: MySQL / MariaDB
* **Grafik & Visualisasi**: Chart.js v4.x (via CDN)
* **Dialog & Modal**: SweetAlert2 (via CDN)
* **PDF Generator**: barryvdh/laravel-dompdf v3.1
* **Ikonografi**: Bootstrap Icons

---

## 🚀 Fitur Lengkap (Checklist Kepatuhan Tugas)

### 📦 Tugas 1: Fitur Pengembalian Buku & Perhitungan Denda (40%)
- [x] **Pengembalian Mandiri**: Tombol "Kembalikan Buku" dinamis di detail transaksi jika status masih `Dipinjam`.
- [x] **Konfirmasi SweetAlert2**: Dialog konfirmasi interaktif SweetAlert2 sebelum memproses pengembalian buku.
- [x] **Kalkulasi Denda Otomatis**: Perhitungan denda keterlambatan sebesar **Rp 5.000 / hari** berdasarkan tanggal kembali.
- [x] **Stok Terintegrasi**: Stok buku otomatis bertambah (+1) saat buku berhasil dikembalikan.

### 📊 Tugas 2: Laporan Transaksi Komprehensif (30%)
- [x] **Akses Laporan**: Tombol laporan di samping tombol pinjam buku pada daftar transaksi.
- [x] **Filter Rentang Tanggal**: Menyaring laporan berdasarkan tanggal pinjam (dari - sampai).
- [x] **Filter Status Transaksi**: Menyaring transaksi dengan status Semua, Dipinjam, atau Dikembalikan.
- [x] **Filter Anggota**: Dropdown dinamis untuk melihat transaksi per anggota tertentu.
- [x] **Ringkasan Akumulasi**: Menampilkan total transaksi dan jumlah denda dinamis hasil pencarian.
- [x] **Ekspor PDF**: Mengunduh berkas laporan dalam format PDF resmi.

### 🔔 Tugas 3: Notifikasi & Deteksi Keterlambatan (30%)
- [x] **Statistik Dashboard**: Card merah khusus "Buku Terlambat" di dashboard.
- [x] **Widget Buku Terlambat**: Daftar nama anggota yang terlambat mengembalikan buku beserta selisih hari keterlambatannya.
- [x] **Badge Terlambat**: Indikator merah "Terlambat X Hari" pada tabel daftar transaksi.
- [x] **Alert Detail Peringatan**: Banner peringatan estimasi denda berjalan di halaman detail transaksi.

### 🔍 Fitur Tambahan & Praktikum (Bonus Pelengkap)
- [x] **Global Search (Praktikum 3)**: Kolom search box di navbar dekat profil untuk mencari Buku, Anggota, dan Transaksi dengan tabbed interface & keyword highlighting.
- [x] **Enhanced Dashboard (Praktikum 2)**: 8 Card statistik lengkap & 2 Grafik Chart.js (Line + Doughnut).
- [x] **Top 5 Anggota Teraktif**: Tabel keaktifan peminjaman anggota di dashboard.
- [x] **Responsive Mobile Layout**: Penyesuaian search box mobile di dalam hamburger menu.

---

## 🛠️ Instalasi Step-by-Step

Jalankan perintah berikut secara berurutan di terminal lokal Anda:

1. **Clone Repositori**:
   ```bash
   git clone <link-repository-github-anda>
   cd perpustakaan
   ```

2. **Install Dependensi Composer (PHP)**:
   ```bash
   composer install
   ```

3. **Install Dependensi NPM (JavaScript/Tailwind)**:
   ```bash
   npm install
   ```

4. **Konfigurasi Environment**:
   Salin file konfigurasi contoh dan buat application key:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```
   *Catatan: Sesuaikan nama dan kredensial database Anda di dalam file `.env` yang baru dibuat.*

5. **Jalankan Migrasi & Database Seeder**:
   ```bash
   php artisan migrate --seed
   ```

6. **Kompilasi Aset Frontend (Tailwind/Vite)**:
   ```bash
   npm run build
   ```

7. **Jalankan Server Lokal**:
   ```bash
   php artisan serve
   ```
   Akses sistem melalui alamat browser: `http://localhost:8000`.

---

## 📸 Dokumentasi Screenshots
*(Simpan seluruh file tangkapan layar Anda di dalam folder `screenshots/` agar tampil di bawah ini)*

### 1. Dashboard Utama & Widget Chart
Dashboard lengkap dengan 8 Card statistik, 2 grafik Chart.js, widget buku terlambat, dan peringkat anggota.
![Dashboard Utama](screenshots/das.png)

### 2. Katalog Buku Modern
Desain kartu buku gradasi dengan checkbox bulat dan efek highlight biru saat terpilih.
![Katalog Buku](screenshots/book.png)

### 3. Daftar Transaksi & Tombol Laporan
Tabel list peminjaman buku dengan tombol Laporan di samping tombol Pinjam Buku dan badge merah terlambat.
![Daftar Transaksi](screenshots/lapi.png)

### 4. Detail Transaksi & SweetAlert2
Halaman rincian transaksi dengan warning banner denda dan modal konfirmasi SweetAlert2.
![Detail Transaksi](screenshots/ler.png)

### 5. Halaman Laporan & Filter Laporan
Halaman penyaringan laporan transaksi beserta perhitungan total denda berjalan.
![Laporan Transaksi](screenshots/lap.png)

### 6. Berkas PDF Cetak Laporan
Tampilan dokumen cetak ekspor laporan format PDF.
![Laporan PDF](screenshots/pdf.png)

### 7. Global Search & Tab Highlights
Search box di navbar atas dekat profil dan halaman pencarian global ber-tab dengan teks kuning stabilo.
![Global Search](screenshots/search.png)

---

## 👤 Author Info
* **Nama Lengkap**: [Nama Lengkap Anda]
* **NIM**: [NIM Anda]
* **Kelas**: [Kelas Praktikum Anda]
* **Instansi**: Universitas Islam Negeri KH. Abdurrahman Wahid Pekalongan (UIN Gusdur)
* **Kredensial Login Pengujian**:
  * **Email Admin**: `admin@perpustakaan.com`
  * **Password**: `password123`
